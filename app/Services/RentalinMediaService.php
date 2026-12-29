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

        // Cek double extension berbahaya seperti payload.php.jpg -> hanya tolak jika akhiran executable,
        // atau jika mengandung .php. di nama file yang bisa dieksekusi Apache lama.
        if (preg_match('/\.(php\d?|phtml|phar|htaccess)\b/i', $originalName)) {
            throw ValidationException::withMessages([
                'file' => ['Nama file mengandung ekstensi yang tidak diizinkan.'],
            ]);
        }
    }

    /**
     * Simpan file ke disk public RentSpace dan kembalikan metadata publiknya.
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

        $storedName = Str::lower(Str::random(12)) . '-' . $slug . ($ext !== '' ? '.' . $ext : '');
        $mimeType = (string) ($file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream');
        $sizeBytes = (int) ($file->getSize() ?: 0);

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
     * Mengembalikan null jika URL tidak valid atau terindikasi path traversal.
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

        // Wajib minimal folder/filename (2 segmen), folder hanya alfanumerik/_/-, tidak di root /storage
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

        // Pastikan path fisik bila ada tetap berada di dalam root disk `public`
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

    /**
     * Hapus file fisik berdasarkan URL publiknya secara aman.
     *
     * @return bool true jika path valid (dan file terhapus atau memang sudah tidak ada), false jika path tidak aman/invalid.
     */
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
