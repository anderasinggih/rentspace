<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RentalinMediaService
{
    /**
     * Ekstensi berbahaya (script server, executable, markup aktif) yang wajib ditolak.
     */
    public const BLOCKED_EXTENSIONS = [
        'php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'php7', 'php8', 'phps',
        'cgi', 'pl', 'py', 'rb', 'sh', 'bash', 'zsh', 'ksh',
        'exe', 'dll', 'bat', 'cmd', 'com', 'scr', 'msi', 'vbs', 'ps1', 'jar',
        'htaccess', 'htpasswd', 'ini', 'env',
        'htm', 'html', 'shtml', 'xhtml', 'svg', 'svgz', 'js', 'mjs', 'cjs',
        'jsp', 'jspx', 'asp', 'aspx', 'cfm',
    ];

    public const DEFAULT_FOLDER = 'feed';

    /**
     * Target ukuran maksimal hasil auto-kompres gambar (~200 KB).
     */
    public const TARGET_IMAGE_MAX_BYTES = 204800; // 200 KB

    /**
     * Dimensi sisi terpanjang maksimum sebelum kompresi.
     */
    public const MAX_IMAGE_DIMENSION = 1600;

    public function sanitizeFolder(?string $folder): string
    {
        $folder = trim((string) $folder);
        if ($folder === '') {
            return self::DEFAULT_FOLDER;
        }

        if (!preg_match('/^[a-zA-Z0-9_-]{1,50}$/', $folder)) {
            throw ValidationException::withMessages([
                'folder' => ['Nama folder hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).'],
            ]);
        }

        return strtolower($folder);
    }

    public function assertSafeFile(UploadedFile $file): void
    {
        $originalName = (string) $file->getClientOriginalName();
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $guessedExt = strtolower((string) $file->guessExtension());

        if ($ext !== '' && in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
            throw ValidationException::withMessages([
                'file' => ["Ekstensi file .{$ext} tidak diizinkan demi keamanan."],
            ]);
        }

        if ($guessedExt !== '' && in_array($guessedExt, self::BLOCKED_EXTENSIONS, true)) {
            throw ValidationException::withMessages([
                'file' => ["Tipe file ({$guessedExt}) tidak diizinkan demi keamanan."],
            ]);
        }

        if (preg_match('/\.(php\d?|phtml|phar|htaccess)\b/i', $originalName)) {
            throw ValidationException::withMessages([
                'file' => ['Nama file mengandung ekstensi yang tidak diizinkan.'],
            ]);
        }
    }

    /**
     * Simpan file ke disk public RentSpace.
     * Jika berupa foto (JPEG/PNG/WebP/BMP), otomatis dikompres ke ~200 KB sambil menjaga rasio asli.
     *
     * @return array{url: string, filename: string, mime_type: string, size_bytes: int, path: string}
     */
    public function storeUploadedFile(UploadedFile $file, ?string $folder = self::DEFAULT_FOLDER, ?string $baseUrl = null): array
    {
        $cleanFolder = $this->sanitizeFolder($folder);
        $this->assertSafeFile($file);

        $originalName = basename((string) $file->getClientOriginalName());
        $originalName = trim($originalName) !== '' ? $originalName : 'lampiran';

        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if ($ext === '') {
            $ext = strtolower((string) $file->guessExtension());
            if ($ext !== '' && in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
                $ext = 'bin';
            }
        }

        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        $slug = Str::slug(Str::limit($baseName, 60, ''), '-');
        if ($slug === '') {
            $slug = 'file';
        }

        $mimeType = (string) ($file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream');
        $sizeBytes = (int) ($file->getSize() ?: 0);

        // Auto-kompres foto statis ke target ~200 KB dengan rasio asli tetap utuh
        $compressed = $this->tryCompressImage($file, $mimeType, $ext);
        if ($compressed !== null) {
            $outExt = $compressed['ext'];
            $storedName = Str::lower(Str::random(12)) . '-' . $slug . '.' . $outExt;
            $relativePath = $cleanFolder . '/' . $storedName;

            $saved = Storage::disk('public')->put($relativePath, $compressed['binary']);
            if (!$saved) {
                throw new \RuntimeException('Gagal menyimpan file gambar terkompresi ke storage RentSpace.');
            }

            $outFilename = ($baseName !== '' ? $baseName : 'foto') . '.' . $outExt;

            return [
                'url' => $this->buildPublicUrl($relativePath, $baseUrl),
                'filename' => $outFilename,
                'mime_type' => $compressed['mime_type'],
                'size_bytes' => $compressed['size_bytes'],
                'path' => $relativePath,
            ];
        }

        $storedName = Str::lower(Str::random(12)) . '-' . $slug . ($ext !== '' ? '.' . $ext : '');
        $relativePath = Storage::disk('public')->putFileAs($cleanFolder, $file, $storedName);
        if (!$relativePath) {
            throw new \RuntimeException('Gagal menyimpan file ke storage RentSpace.');
        }

        return [
            'url' => $this->buildPublicUrl($relativePath, $baseUrl),
            'filename' => $originalName,
            'mime_type' => $mimeType,
            'size_bytes' => $sizeBytes,
            'path' => $relativePath,
        ];
    }

    /**
     * Kompres foto statis (JPEG/PNG/WebP/BMP) ke target <= 200 KB tanpa memotong rasio asli.
     *
     * @return array{binary: string, ext: string, mime_type: string, size_bytes: int}|null
     */
    private function tryCompressImage(UploadedFile $file, string $mimeType, string $ext): ?array
    {
        if (!function_exists('imagecreatefromstring') || !function_exists('imagecreatetruecolor')) {
            return null;
        }

        $lowerMime = strtolower($mimeType);
        $compressibleMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/bmp', 'image/x-ms-bmp'];
        $compressibleExts = ['jpg', 'jpeg', 'png', 'webp', 'bmp'];

        // Jangan kompres GIF agar animasi tetap jalan
        if ($lowerMime === 'image/gif' || $ext === 'gif') {
            return null;
        }

        if (!in_array($lowerMime, $compressibleMimes, true) && !in_array($ext, $compressibleExts, true)) {
            return null;
        }

        $realPath = $file->getRealPath();
        if (!$realPath || !is_readable($realPath)) {
            return null;
        }

        $rawBytes = @file_get_contents($realPath);
        if ($rawBytes === false || $rawBytes === '') {
            return null;
        }

        $source = @imagecreatefromstring($rawBytes);
        if (!$source) {
            return null;
        }

        // Perbaiki orientasi EXIF (foto kamera HP) sebelum membaca lebar/tinggi
        $exifRotated = false;
        if (function_exists('exif_read_data') && in_array($lowerMime, ['image/jpeg', 'image/jpg'], true)) {
            try {
                $exif = @exif_read_data($realPath);
                $orientation = (int) ($exif['Orientation'] ?? 1);
                if (in_array($orientation, [3, 6, 8], true)) {
                    $angle = match ($orientation) {
                        3 => 180,
                        6 => -90,
                        8 => 90,
                    };
                    $rotated = @imagerotate($source, $angle, 0);
                    if ($rotated) {
                        imagedestroy($source);
                        $source = $rotated;
                        $exifRotated = true;
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan error EXIF
            }
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);
        if ($origWidth <= 0 || $origHeight <= 0) {
            imagedestroy($source);
            return null;
        }

        $origSize = strlen($rawBytes);
        // Jika foto sudah <= 200 KB, dimensinya sudah wajar, dan tidak perlu rotasi EXIF, simpan aslinya saja
        if (!$exifRotated && $origSize <= self::TARGET_IMAGE_MAX_BYTES && max($origWidth, $origHeight) <= self::MAX_IMAGE_DIMENSION) {
            imagedestroy($source);
            return null;
        }

        $useWebp = function_exists('imagewebp');
        $outExt = $useWebp ? 'webp' : 'jpg';
        $outMime = $useWebp ? 'image/webp' : 'image/jpeg';

        $dimensionSteps = [self::MAX_IMAGE_DIMENSION, 1280, 1024, 800, 640];
        $qualitySteps = [82, 74, 66, 58, 50, 42, 34];

        $bestBinary = null;

        foreach ($dimensionSteps as $maxDim) {
            $scale = min($maxDim / $origWidth, $maxDim / $origHeight, 1.0);
            $targetW = max(1, (int) round($origWidth * $scale));
            $targetH = max(1, (int) round($origHeight * $scale));

            $canvas = imagecreatetruecolor($targetW, $targetH);
            if ($useWebp) {
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                imagefilledrectangle($canvas, 0, 0, $targetW, $targetH, $transparent);
            } else {
                $white = imagecolorallocate($canvas, 255, 255, 255);
                imagefilledrectangle($canvas, 0, 0, $targetW, $targetH, $white);
            }

            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetW, $targetH, $origWidth, $origHeight);

            foreach ($qualitySteps as $quality) {
                ob_start();
                if ($useWebp) {
                    imagewebp($canvas, null, $quality);
                } else {
                    imagejpeg($canvas, null, $quality);
                }
                $encoded = (string) ob_get_clean();

                if ($encoded === '') {
                    continue;
                }

                $bestBinary = $encoded;

                if (strlen($encoded) <= self::TARGET_IMAGE_MAX_BYTES) {
                    imagedestroy($canvas);
                    imagedestroy($source);

                    // Kalau foto asli tidak dirotasi dan ternyata lebih kecil dari hasil encode, pakai asli
                    if (!$exifRotated && $origSize < strlen($encoded)) {
                        return null;
                    }

                    return [
                        'binary' => $encoded,
                        'ext' => $outExt,
                        'mime_type' => $outMime,
                        'size_bytes' => strlen($encoded),
                    ];
                }
            }

            imagedestroy($canvas);
        }

        imagedestroy($source);

        if ($bestBinary === null) {
            return null;
        }

        if (!$exifRotated && $origSize <= strlen($bestBinary)) {
            return null;
        }

        return [
            'binary' => $bestBinary,
            'ext' => $outExt,
            'mime_type' => $outMime,
            'size_bytes' => strlen($bestBinary),
        ];
    }

    public function buildPublicUrl(string $relativePath, ?string $baseUrl = null): string
    {
        $base = rtrim((string) ($baseUrl ?: config('app.url', 'http://localhost')), '/');
        $cleanPath = ltrim($relativePath, '/');

        return $base . '/storage/' . $cleanPath;
    }

    /**
     * Cek apakah URL file di-host pada storage RentSpace.
     */
    public function isHostedHere(?string $url, ?string $requestHost = null): bool
    {
        if (!$url) {
            return false;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (!is_string($path) || !str_starts_with($path, '/storage/')) {
            return false;
        }

        $urlHost = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($urlHost === '') {
            return true;
        }

        $allowedHosts = array_filter([
            strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST)),
            $requestHost ? strtolower($requestHost) : null,
        ]);

        if (empty($allowedHosts)) {
            return true;
        }

        return in_array($urlHost, $allowedHosts, true);
    }

    /**
     * Validasi dan ubah URL media menjadi relative path aman di bawah disk `public`.
     */
    public function resolveSafePublicPath(?string $url): ?string
    {
        if (!is_string($url) || trim($url) === '' || str_contains($url, "\0")) {
            return null;
        }

        $path = parse_url(trim($url), PHP_URL_PATH);
        if (!is_string($path) || !str_starts_with($path, '/storage/')) {
            return null;
        }

        $decoded = rawurldecode($path);
        if (str_contains($decoded, "\0") || str_contains($decoded, '\\') || str_contains($decoded, '..')) {
            return null;
        }

        $relative = ltrim(substr($decoded, strlen('/storage/')), '/');
        if ($relative === '') {
            return null;
        }

        $segments = explode('/', $relative);
        if (count($segments) < 2) {
            return null;
        }

        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return null;
            }
        }

        if (!preg_match('/^[a-zA-Z0-9_-]{1,50}$/', $segments[0])) {
            return null;
        }

        $disk = Storage::disk('public');
        $rootReal = realpath($disk->path(''));
        $targetPath = $disk->path($relative);

        if ($rootReal !== false && file_exists($targetPath)) {
            $targetReal = realpath($targetPath);
            if ($targetReal === false || !str_starts_with($targetReal, $rootReal . DIRECTORY_SEPARATOR)) {
                return null;
            }
        }

        return $relative;
    }

    public function deleteByUrl(?string $url): bool
    {
        $relativePath = $this->resolveSafePublicPath($url);
        if ($relativePath === null) {
            return false;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($relativePath)) {
            $disk->delete($relativePath);
        }

        return true;
    }
}
