<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RentalinMediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RentalinMediaController extends Controller
{
    public function __construct(
        private readonly RentalinMediaService $mediaService,
    ) {}

    /**
     * POST /api/rentalin-media/upload
     * Menerima multipart/form-data (file + optional folder) dari server-to-server
     * maupun direct upload browser dari origin Rentalin.
     */
    public function upload(Request $request): JsonResponse
    {
        if (!$this->isAuthorizedForUpload($request)) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        $maxKb = max(1024, (int) config('services.rentalin.max_upload_kb', 25600));

        $validated = $request->validate([
            'file' => ['required', 'file', "max:{$maxKb}"],
            'folder' => ['nullable', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_-]+$/'],
        ]);

        $folder = $validated['folder'] ?? RentalinMediaService::DEFAULT_FOLDER;
        $baseUrl = $this->resolvePublicBaseUrl($request);

        $stored = $this->mediaService->storeUploadedFile(
            $request->file('file'),
            $folder,
            $baseUrl,
        );

        return response()->json([
            'url' => $stored['url'],
            'filename' => $stored['filename'],
            'mime_type' => $stored['mime_type'],
            'size_bytes' => $stored['size_bytes'],
        ], 201);
    }

    /**
     * POST /api/rentalin-media/delete
     * Wajib menyertakan Authorization: Bearer <RENTALIN_MEDIA_SECRET> atau X-Api-Key.
     */
    public function delete(Request $request): JsonResponse
    {
        if (!$this->hasValidMediaSecret($request)) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        $validated = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
        ]);

        $deleted = $this->mediaService->deleteByUrl($validated['url']);
        if (!$deleted) {
            return response()->json([
                'message' => 'URL media tidak valid atau tidak diizinkan.',
                'deleted' => false,
            ], 422);
        }

        return response()->json([
            'deleted' => true,
        ]);
    }

    private function isAuthorizedForUpload(Request $request): bool
    {
        if ($this->hasValidMediaSecret($request)) {
            return true;
        }

        $configured = (string) config('services.rentalin.web_origin', 'https://rentalin-mu.vercel.app');
        $allowedOrigins = array_values(array_filter(array_map(
            fn ($item) => strtolower(rtrim(trim($item), '/')),
            explode(',', $configured)
        )));

        $requestOrigin = strtolower(rtrim((string) $request->headers->get('Origin', ''), '/'));
        if ($requestOrigin !== '' && in_array($requestOrigin, $allowedOrigins, true)) {
            return true;
        }

        return false;
    }

    private function hasValidMediaSecret(Request $request): bool
    {
        $secret = (string) config('services.rentalin.media_secret', '');
        if ($secret === '') {
            return false;
        }

        $bearer = (string) ($request->bearerToken() ?? '');
        if ($bearer !== '' && hash_equals($secret, $bearer)) {
            return true;
        }

        $apiKey = (string) $request->header('X-Api-Key', '');
        if ($apiKey !== '' && hash_equals($secret, $apiKey)) {
            return true;
        }

        return false;
    }

    private function resolvePublicBaseUrl(Request $request): string
    {
        $appUrl = rtrim((string) config('app.url', ''), '/');
        $requestOrigin = rtrim($request->getSchemeAndHttpHost(), '/');

        // Jika APP_URL masih localhost (misal lupa diubah di hosting), pakai host request aktual.
        if ($appUrl === '' || str_contains($appUrl, 'localhost') || str_contains($appUrl, '127.0.0.1')) {
            if ($requestOrigin !== '' && !str_contains($requestOrigin, 'localhost')) {
                return $requestOrigin;
            }
        }

        return $appUrl !== '' ? $appUrl : $requestOrigin;
    }
}
