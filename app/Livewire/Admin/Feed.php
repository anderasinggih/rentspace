<?php

namespace App\Livewire\Admin;

use App\Models\StaffLog;
use App\Services\RentalinFeedService;
use App\Services\RentalinMediaService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;

class Feed extends Component
{
    use WithFileUploads;

    // Search & Pagination
    public string $search = '';
    public int $page = 1;
    public int $perPage = 20;

    // Composer Form (tertutup default; dibuka lewat tombol +)
    public bool $showComposer = false;
    public string $body = '';
    public array $uploads = [];
    public array $newUploads = [];

    // Per-post comments & UI state
    public array $commentBodies = [];
    public array $openComments = [];
    public ?string $previewImageUrl = null;
    public ?string $previewImageName = null;

    // Feedback
    public ?string $flashSuccess = null;
    public ?string $flashError = null;

    // Cached feed payload
    public array $posts = [];
    public array $meta = [
        'current_page' => 1,
        'last_page' => 1,
        'per_page' => 20,
        'total' => 0,
    ];
    public ?string $loadError = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function mount(): void
    {
        $this->loadFeed();
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
        $this->loadFeed();
    }

    public function goToPage(int $page): void
    {
        $last = max(1, (int) ($this->meta['last_page'] ?? 1));
        $this->page = max(1, min($last, $page));
        $this->loadFeed();
    }

    public function openComposer(): void
    {
        $this->showComposer = true;
        $this->resetErrorBag();
    }

    public function closeComposer(): void
    {
        $this->showComposer = false;
        $this->resetErrorBag();
    }

    public function updatedNewUploads(): void
    {
        if (!empty($this->newUploads)) {
            $merged = array_merge($this->uploads, $this->newUploads);
            $this->uploads = array_slice($merged, 0, 10);
            $this->newUploads = [];
        }
    }

    public function removeUpload(int $index): void
    {
        if (isset($this->uploads[$index])) {
            unset($this->uploads[$index]);
            $this->uploads = array_values($this->uploads);
        }
    }

    public function toggleComments(string $postId): void
    {
        if (!empty($this->openComments[$postId])) {
            unset($this->openComments[$postId]);
        } else {
            $this->openComments[$postId] = true;
        }
    }

    public function openImagePreview(string $url, string $name = ''): void
    {
        $this->previewImageUrl = $url;
        $this->previewImageName = $name;
    }

    public function closeImagePreview(): void
    {
        $this->previewImageUrl = null;
        $this->previewImageName = null;
    }

    public function loadFeed(): void
    {
        $service = app(RentalinFeedService::class);
        $this->loadError = null;

        $result = $service->listPosts([
            'q' => trim($this->search),
            'page' => $this->page,
            'per_page' => $this->perPage,
        ]);

        if (!$result['ok']) {
            $this->loadError = $result['error'];
            $this->posts = [];
            return;
        }

        $this->posts = $result['data'];
        $this->meta = $result['meta'];
    }

    public function createPost(): void
    {
        $this->flashSuccess = null;
        $this->flashError = null;
        $this->resetErrorBag();

        $maxKb = max(1024, (int) config('services.rentalin.max_upload_kb', 25600));

        $this->validate([
            'body' => ['nullable', 'string', 'max:5000'],
            'uploads' => ['nullable', 'array', 'max:10'],
            'uploads.*' => ['file', "max:{$maxKb}"],
        ], [
            'uploads.max' => 'Maksimal 10 file per postingan.',
            'uploads.*.max' => 'Ukuran file melebihi batas maksimum (' . round($maxKb / 1024) . ' MB).',
        ]);

        if (trim($this->body) === '' && empty($this->uploads)) {
            $this->addError('body', 'Tulis caption atau lampirkan minimal satu file.');
            return;
        }

        $mediaService = app(RentalinMediaService::class);
        $feedService = app(RentalinFeedService::class);

        $storedFiles = [];
        $attachmentUrls = [];
        $baseUrl = $this->resolvePublicBaseUrl();

        try {
            foreach ($this->uploads as $file) {
                $stored = $mediaService->storeUploadedFile($file, RentalinMediaService::DEFAULT_FOLDER, $baseUrl);
                $storedFiles[] = $stored;
                $attachmentUrls[] = [
                    'url' => $stored['url'],
                    'filename' => $stored['filename'],
                    'mime_type' => $stored['mime_type'],
                    'size_bytes' => $stored['size_bytes'],
                ];
            }
        } catch (ValidationException $e) {
            $this->rollbackStoredFiles($storedFiles, $mediaService);
            foreach ($e->errors() as $messages) {
                $this->addError('uploads', $messages[0] ?? 'File tidak diizinkan.');
            }
            return;
        } catch (\Throwable $e) {
            $this->rollbackStoredFiles($storedFiles, $mediaService);
            Log::warning('Feed file upload failed', ['error' => $e->getMessage()]);
            $this->flashError = 'Gagal menyimpan file lampiran ke storage.';
            return;
        }

        $user = auth()->user();
        $result = $feedService->createPost([
            'source' => 'rentspace',
            'author_name' => $user->name ?? 'User',
            'author_role' => $user->role ?? 'staff',
            'author_branch' => $feedService->defaultBranch(),
            'body' => trim($this->body),
            'attachment_urls' => $attachmentUrls,
        ]);

        if (!$result['ok']) {
            $this->rollbackStoredFiles($storedFiles, $mediaService);
            $this->flashError = $result['error'] ?? 'Gagal mempublikasikan postingan.';
            return;
        }

        $this->recordLog('feed_create', 'Membuat postingan Feed baru');

        $this->body = '';
        $this->uploads = [];
        $this->newUploads = [];
        $this->showComposer = false;
        $this->page = 1;
        $this->flashSuccess = 'Postingan berhasil dibagikan.';

        $this->loadFeed();
    }

    public function addComment(string $postId): void
    {
        $this->flashSuccess = null;
        $this->flashError = null;

        $text = trim((string) ($this->commentBodies[$postId] ?? ''));
        if ($text === '') {
            $this->addError("commentBodies.{$postId}", 'Tulis komentar terlebih dahulu.');
            return;
        }

        $service = app(RentalinFeedService::class);
        $user = auth()->user();

        $result = $service->createComment($postId, [
            'source' => 'rentspace',
            'author_name' => $user->name ?? 'User',
            'author_role' => $user->role ?? 'staff',
            'author_branch' => $service->defaultBranch(),
            'body' => $text,
        ]);

        if (!$result['ok']) {
            $this->flashError = $result['error'] ?? 'Gagal mengirim komentar.';
            return;
        }

        $this->commentBodies[$postId] = '';
        $this->openComments[$postId] = true;
        $this->loadFeed();
    }

    public function deletePost(string $postId): void
    {
        $this->flashSuccess = null;
        $this->flashError = null;

        $service = app(RentalinFeedService::class);
        $post = collect($this->posts)->first(fn ($item) => (string) ($item['id'] ?? '') === (string) $postId);

        if (!$post) {
            $fetched = $service->getPost($postId);
            $post = $fetched['data'] ?? null;
        }

        if (!$post) {
            $this->flashError = 'Postingan tidak ditemukan.';
            return;
        }

        if (!$service->canDeletePost(auth()->user(), $post)) {
            $this->flashError = 'Anda tidak memiliki izin untuk menghapus postingan ini.';
            return;
        }

        $result = $service->deletePost($postId, $post);
        if (!$result['ok']) {
            $this->flashError = $result['error'] ?? 'Gagal menghapus postingan.';
            return;
        }

        $this->recordLog('feed_delete', 'Menghapus postingan Feed #' . $postId);

        $this->flashSuccess = 'Postingan berhasil dihapus.';
        $this->loadFeed();
    }

    public function canDelete(array $post): bool
    {
        return app(RentalinFeedService::class)->canDeletePost(auth()->user(), $post);
    }

    public function normalizeAttachments(array $post): array
    {
        $raw = $post['attachments'] ?? $post['attachment_urls'] ?? [];
        if (!is_array($raw)) {
            return [];
        }

        $normalized = [];
        foreach ($raw as $item) {
            if (is_string($item) && trim($item) !== '') {
                $url = trim($item);
                $filename = basename((string) parse_url($url, PHP_URL_PATH)) ?: 'lampiran';
                $normalized[] = [
                    'url' => $url,
                    'filename' => $filename,
                    'mime_type' => $this->guessMimeFromFilename($filename),
                    'size_bytes' => null,
                ];
            } elseif (is_array($item) && !empty($item['url'])) {
                $url = (string) $item['url'];
                $filename = (string) ($item['filename'] ?? $item['name'] ?? basename((string) parse_url($url, PHP_URL_PATH)) ?: 'lampiran');
                $mime = (string) ($item['mime_type'] ?? $item['mime'] ?? $this->guessMimeFromFilename($filename));
                $normalized[] = [
                    'url' => $url,
                    'filename' => $filename,
                    'mime_type' => $mime,
                    'size_bytes' => isset($item['size_bytes']) ? (int) $item['size_bytes'] : (isset($item['size']) ? (int) $item['size'] : null),
                ];
            }
        }

        return $normalized;
    }

    public function formatTime(?string $iso): string
    {
        if (!$iso) {
            return '';
        }

        try {
            $dt = Carbon::parse($iso)->setTimezone(config('app.timezone', 'Asia/Jakarta'));
            return $dt->diffInDays(now()) < 7
                ? $dt->diffForHumans()
                : $dt->format('d M Y, H:i');
        } catch (\Throwable $e) {
            return $iso;
        }
    }

    public function isImageUpload(mixed $file): bool
    {
        if (!$file || !method_exists($file, 'getMimeType')) {
            return false;
        }
        $mime = strtolower((string) ($file->getMimeType() ?: $file->getClientMimeType() ?: ''));
        return str_starts_with($mime, 'image/') && method_exists($file, 'isPreviewable') && $file->isPreviewable();
    }

    public function formatBytes(?int $bytes): string
    {
        if (!$bytes || $bytes <= 0) {
            return '';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    private function guessMimeFromFilename(string $filename): string
    {
        return match (strtolower(pathinfo($filename, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'mov' => 'video/quicktime',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }

    private function rollbackStoredFiles(array $storedFiles, RentalinMediaService $mediaService): void
    {
        foreach ($storedFiles as $stored) {
            if (!empty($stored['url'])) {
                $mediaService->deleteByUrl($stored['url']);
            }
        }
    }

    private function resolvePublicBaseUrl(): string
    {
        $appUrl = rtrim((string) config('app.url', ''), '/');
        $requestOrigin = rtrim((string) request()->getSchemeAndHttpHost(), '/');

        if ($appUrl === '' || str_contains($appUrl, 'localhost') || str_contains($appUrl, '127.0.0.1')) {
            if ($requestOrigin !== '' && !str_contains($requestOrigin, 'localhost')) {
                return $requestOrigin;
            }
        }

        return $appUrl !== '' ? $appUrl : $requestOrigin;
    }

    private function recordLog(string $action, string $description): void
    {
        try {
            if (class_exists(StaffLog::class) && auth()->check()) {
                StaffLog::create([
                    'user_id' => auth()->id(),
                    'action' => $action,
                    'description' => $description,
                ]);
            }
        } catch (\Throwable $e) {
            // Non-blocking audit log
        }
    }

    public function render()
    {
        return view('livewire.admin.feed')->layout('layouts.admin', [
            'title' => 'Feed',
            'fullWidth' => true,
        ]);
    }
}
