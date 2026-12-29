<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RentalinFeedService
{
    public function __construct(
        private readonly RentalinMediaService $mediaService,
    ) {}

    public function isConfigured(): bool
    {
        return $this->baseUrl() !== '' && $this->apiToken() !== '';
    }

    public function baseUrl(): string
    {
        return rtrim((string) config('services.rentalin.feed_api_url', ''), '/');
    }

    public function apiToken(): string
    {
        return (string) config('services.rentalin.feed_api_token', '');
    }

    public function defaultBranch(): string
    {
        $city = trim((string) Setting::getVal('city_name', 'Purwokerto'));
        return $city !== '' ? "RentSpace {$city}" : 'RentSpace';
    }

    /**
     * GET /api/feed?q=&page=&per_page=20
     *
     * @return array{ok: bool, data: array<int, array<string, mixed>>, meta: array<string, int>, error: ?string}
     */
    public function listPosts(array $filters = []): array
    {
        $defaultMeta = [
            'current_page' => max(1, (int) ($filters['page'] ?? 1)),
            'last_page' => 1,
            'per_page' => max(1, (int) ($filters['per_page'] ?? 20)),
            'total' => 0,
        ];

        if (!$this->isConfigured()) {
            return [
                'ok' => false,
                'data' => [],
                'meta' => $defaultMeta,
                'error' => 'Konfigurasi API Feed Rentalin belum lengkap di .env.',
            ];
        }

        $query = array_filter([
            'q' => isset($filters['q']) ? trim((string) $filters['q']) : null,
            'page' => max(1, (int) ($filters['page'] ?? 1)),
            'per_page' => max(1, min(50, (int) ($filters['per_page'] ?? 20))),
        ], fn ($v) => $v !== null && $v !== '');

        try {
            $response = $this->client(10)->get($this->baseUrl(), $query);

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'data' => [],
                    'meta' => $defaultMeta,
                    'error' => $this->extractErrorMessage($response->json(), 'Gagal memuat Feed dari Rentalin (HTTP ' . $response->status() . ').'),
                ];
            }

            $json = $response->json();
            return [
                'ok' => true,
                'data' => is_array($json['data'] ?? null) ? $json['data'] : [],
                'meta' => array_merge($defaultMeta, is_array($json['meta'] ?? null) ? $json['meta'] : []),
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('Rentalin feed listPosts failed', ['error' => $e->getMessage()]);
            return [
                'ok' => false,
                'data' => [],
                'meta' => $defaultMeta,
                'error' => 'Tidak dapat terhubung ke server Feed. Silakan coba lagi.',
            ];
        }
    }

    /**
     * GET /api/feed/{id}
     *
     * @return array{ok: bool, data: ?array<string, mixed>, error: ?string}
     */
    public function getPost(int|string $id): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'data' => null, 'error' => 'Konfigurasi API Rentalin belum lengkap.'];
        }

        try {
            $response = $this->client(10)->get($this->baseUrl() . '/' . urlencode((string) $id));
            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'data' => null,
                    'error' => $this->extractErrorMessage($response->json(), 'Postingan tidak ditemukan.'),
                ];
            }

            $json = $response->json();
            return [
                'ok' => true,
                'data' => is_array($json['data'] ?? null) ? $json['data'] : null,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('Rentalin feed getPost failed', ['id' => $id, 'error' => $e->getMessage()]);
            return ['ok' => false, 'data' => null, 'error' => 'Gagal memuat detail postingan.'];
        }
    }

    /**
     * POST /api/feed
     *
     * @return array{ok: bool, data: ?array<string, mixed>, error: ?string}
     */
    public function createPost(array $payload): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'data' => null, 'error' => 'Konfigurasi API Rentalin belum lengkap.'];
        }

        $body = trim((string) ($payload['body'] ?? ''));
        $attachmentUrls = array_values($payload['attachment_urls'] ?? []);

        if ($body === '' && empty($attachmentUrls)) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'Tulis caption atau lampirkan minimal satu file.',
            ];
        }

        $bodyPayload = [
            'source' => 'rentspace',
            'author_name' => trim((string) ($payload['author_name'] ?? 'User')),
            'author_role' => trim((string) ($payload['author_role'] ?? 'staff')),
            'author_branch' => trim((string) ($payload['author_branch'] ?? $this->defaultBranch())),
            'body' => $body !== '' ? $body : null,
            'attachment_urls' => $attachmentUrls,
        ];

        try {
            $response = $this->client(15)->post($this->baseUrl(), $bodyPayload);

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'data' => null,
                    'error' => $this->extractErrorMessage($response->json(), 'Gagal mempublikasikan postingan (HTTP ' . $response->status() . ').'),
                ];
            }

            $json = $response->json();
            return [
                'ok' => true,
                'data' => is_array($json['data'] ?? null) ? $json['data'] : $json,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('Rentalin feed createPost failed', ['error' => $e->getMessage()]);
            return ['ok' => false, 'data' => null, 'error' => 'Gagal terhubung ke server Feed saat menyimpan postingan.'];
        }
    }

    /**
     * PATCH /api/feed/{id} (fallback PUT jika 405).
     *
     * @return array{ok: bool, data: ?array<string, mixed>, error: ?string}
     */
    public function updatePost(int|string $postId, array $payload): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'data' => null, 'error' => 'Konfigurasi API Rentalin belum lengkap.'];
        }

        $body = trim((string) ($payload['body'] ?? ''));
        $attachmentUrls = array_values($payload['attachment_urls'] ?? []);

        if ($body === '' && empty($attachmentUrls)) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'Tulis caption atau lampirkan minimal satu file.',
            ];
        }

        $bodyPayload = [
            'body' => $body !== '' ? $body : null,
            'attachment_urls' => $attachmentUrls,
        ];

        $url = $this->baseUrl() . '/' . urlencode((string) $postId);

        try {
            $response = $this->client(15)->patch($url, $bodyPayload);
            if ($response->status() === 405) {
                $response = $this->client(15)->put($url, $bodyPayload);
            }

            if ($response->status() === 405) {
                return [
                    'ok' => false,
                    'data' => null,
                    'error' => 'Server API Rentalin belum mendukung edit postingan (PATCH/PUT /api/feed/{id} mengembalikan 405).',
                ];
            }

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'data' => null,
                    'error' => $this->extractErrorMessage($response->json(), 'Gagal memperbarui postingan (HTTP ' . $response->status() . ').'),
                ];
            }

            $json = $response->json();
            return [
                'ok' => true,
                'data' => is_array($json['data'] ?? null) ? $json['data'] : $json,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('Rentalin feed updatePost failed', ['post_id' => $postId, 'error' => $e->getMessage()]);
            return ['ok' => false, 'data' => null, 'error' => 'Gagal terhubung ke server Feed saat memperbarui postingan.'];
        }
    }

    /**
     * POST /api/feed/{id}/comments
     *
     * @return array{ok: bool, data: ?array<string, mixed>, error: ?string}
     */
    public function createComment(int|string $postId, array $payload): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'data' => null, 'error' => 'Konfigurasi API Rentalin belum lengkap.'];
        }

        $body = trim((string) ($payload['body'] ?? ''));
        if ($body === '') {
            return ['ok' => false, 'data' => null, 'error' => 'Komentar tidak boleh kosong.'];
        }

        $bodyPayload = [
            'source' => 'rentspace',
            'author_name' => trim((string) ($payload['author_name'] ?? 'User')),
            'author_role' => trim((string) ($payload['author_role'] ?? 'staff')),
            'author_branch' => trim((string) ($payload['author_branch'] ?? $this->defaultBranch())),
            'body' => $body,
        ];

        try {
            $response = $this->client(12)->post(
                $this->baseUrl() . '/' . urlencode((string) $postId) . '/comments',
                $bodyPayload
            );

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'data' => null,
                    'error' => $this->extractErrorMessage($response->json(), 'Gagal mengirim komentar (HTTP ' . $response->status() . ').'),
                ];
            }

            $json = $response->json();
            return [
                'ok' => true,
                'data' => is_array($json['data'] ?? null) ? $json['data'] : $json,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('Rentalin feed createComment failed', ['post_id' => $postId, 'error' => $e->getMessage()]);
            return ['ok' => false, 'data' => null, 'error' => 'Gagal mengirim komentar ke server Feed.'];
        }
    }

    /**
     * DELETE /api/feed/{id}
     * Jika attachment di-host di RentSpace, hapus juga file fisiknya setelah berhasil dihapus di Rentalin.
     *
     * @return array{ok: bool, deleted_local_files: int, error: ?string}
     */
    public function deletePost(int|string $postId, ?array $knownPost = null): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'deleted_local_files' => 0, 'error' => 'Konfigurasi API Rentalin belum lengkap.'];
        }

        $postData = $knownPost;
        if ($postData === null) {
            $fetched = $this->getPost($postId);
            if ($fetched['ok'] && is_array($fetched['data'])) {
                $postData = $fetched['data'];
            }
        }

        try {
            $response = $this->client(12)->delete($this->baseUrl() . '/' . urlencode((string) $postId));

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'deleted_local_files' => 0,
                    'error' => $this->extractErrorMessage($response->json(), 'Gagal menghapus postingan (HTTP ' . $response->status() . ').'),
                ];
            }

            $deletedLocal = 0;
            $attachments = $this->extractAttachmentUrls($postData ?? []);
            foreach ($attachments as $url) {
                if ($this->mediaService->isHostedHere($url) && $this->mediaService->deleteByUrl($url)) {
                    $deletedLocal++;
                }
            }

            return ['ok' => true, 'deleted_local_files' => $deletedLocal, 'error' => null];
        } catch (\Throwable $e) {
            Log::warning('Rentalin feed deletePost failed', ['post_id' => $postId, 'error' => $e->getMessage()]);
            return ['ok' => false, 'deleted_local_files' => 0, 'error' => 'Gagal menghapus postingan di server Feed.'];
        }
    }

    /**
     * Aturan hapus di RentSpace:
     * - Hanya postingan ber-source `rentspace` yang bisa dihapus dari RentSpace.
     * - Owner/Admin bisa hapus postingan RentSpace mana saja.
     * - User biasa hanya bisa hapus postingannya sendiri.
     */
    public function canDeletePost(?User $user, array $post): bool
    {
        if (!$user) {
            return false;
        }

        $source = strtolower(trim((string) ($post['source'] ?? '')));
        if ($source !== 'rentspace') {
            return false;
        }

        $role = strtolower(trim((string) ($user->role ?? '')));
        if (in_array($role, ['owner', 'admin'], true)) {
            return true;
        }

        $authorName = strtolower(trim((string) ($post['author_name'] ?? '')));
        $userName = strtolower(trim((string) ($user->name ?? '')));

        return $authorName !== '' && $userName !== '' && $authorName === $userName;
    }

    public function canEditPost(?User $user, array $post): bool
    {
        return $this->canDeletePost($user, $post);
    }

    /**
     * @return list<string>
     */
    public function extractAttachmentUrls(array $post): array
    {
        $raw = $post['attachments'] ?? $post['attachment_urls'] ?? [];
        if (!is_array($raw)) {
            return [];
        }

        $urls = [];
        foreach ($raw as $item) {
            if (is_string($item) && trim($item) !== '') {
                $urls[] = trim($item);
            } elseif (is_array($item) && !empty($item['url']) && is_string($item['url'])) {
                $urls[] = trim($item['url']);
            }
        }

        return array_values(array_unique($urls));
    }

    private function client(int $timeoutSeconds = 10): PendingRequest
    {
        return Http::withToken($this->apiToken())
            ->acceptJson()
            ->timeout($timeoutSeconds);
    }

    private function extractErrorMessage(mixed $json, string $fallback): string
    {
        if (is_array($json)) {
            if (!empty($json['message']) && is_string($json['message'])) {
                return $json['message'];
            }
            if (!empty($json['error']) && is_string($json['error'])) {
                return $json['error'];
            }
        }

        return $fallback;
    }
}
