<?php

namespace Tests\Feature;

use App\Livewire\Admin\Feed;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FeedIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private string $apiUrl = 'https://rentalin-mu.vercel.app/api/feed';
    private string $secret = 'test-rentalin-secret-token-123';
    private string $webOrigin = 'https://rentalin-mu.vercel.app';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'https://rentspacepurwokerto.my.id',
            'services.rentalin.feed_api_url' => $this->apiUrl,
            'services.rentalin.feed_api_token' => $this->secret,
            'services.rentalin.media_secret' => $this->secret,
            'services.rentalin.web_origin' => $this->webOrigin,
            'services.rentalin.max_upload_kb' => 25600,
        ]);

        Storage::fake('public');
    }

    public function test_media_upload_preflight_options_returns_204_with_cors_headers(): void
    {
        $response = $this->withHeaders([
            'Origin' => $this->webOrigin,
            'Access-Control-Request-Method' => 'POST',
        ])->options('/api/rentalin-media/upload');

        $response->assertStatus(204);
        $response->assertHeader('Access-Control-Allow-Origin', $this->webOrigin);
        $response->assertHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
        $response->assertHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Api-Key, Accept');
    }

    public function test_media_upload_defaults_to_feed_folder_and_supports_bearer_and_browser_origin(): void
    {
        $file1 = UploadedFile::fake()->image('update-unit.jpg', 300, 300);

        $resBearer = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->secret,
            'Accept' => 'application/json',
        ])->post('/api/rentalin-media/upload', [
            'file' => $file1,
        ]);

        $resBearer->assertStatus(201)
            ->assertHeader('Access-Control-Allow-Origin', $this->webOrigin)
            ->assertJsonStructure(['url', 'filename', 'mime_type', 'size_bytes'])
            ->assertJson([
                'filename' => 'update-unit.jpg',
                'mime_type' => 'image/jpeg',
            ]);

        $url1 = $resBearer->json('url');
        $this->assertStringStartsWith('https://rentspacepurwokerto.my.id/storage/feed/', $url1);
        $relative1 = ltrim(substr(parse_url($url1, PHP_URL_PATH), strlen('/storage/')), '/');
        Storage::disk('public')->assertExists($relative1);

        // Browser direct upload from Rentalin origin with custom folder
        $file2 = UploadedFile::fake()->create('lampiran.pdf', 120, 'application/pdf');

        $resOrigin = $this->withHeaders([
            'Origin' => $this->webOrigin,
            'Accept' => 'application/json',
        ])->post('/api/rentalin-media/upload', [
            'file' => $file2,
            'folder' => 'feed',
        ]);

        $resOrigin->assertStatus(201)
            ->assertHeader('Access-Control-Allow-Origin', $this->webOrigin)
            ->assertJson([
                'filename' => 'lampiran.pdf',
            ]);
    }

    public function test_media_upload_rejects_unauthorized_requests_and_dangerous_files(): void
    {
        $this->withHeaders([
            'Origin' => 'https://evil.example.com',
            'Accept' => 'application/json',
        ])->post('/api/rentalin-media/upload', [
            'file' => UploadedFile::fake()->image('ok.png'),
        ])->assertStatus(401);

        $phpFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-httpd-php');
        $this->withHeaders([
            'X-Api-Key' => $this->secret,
            'Accept' => 'application/json',
        ])->post('/api/rentalin-media/upload', [
            'file' => $phpFile,
        ])->assertStatus(422);

        $this->withHeaders([
            'X-Api-Key' => $this->secret,
            'Accept' => 'application/json',
        ])->post('/api/rentalin-media/upload', [
            'file' => UploadedFile::fake()->image('ok2.png'),
            'folder' => '../etc',
        ])->assertStatus(422);
    }

    public function test_media_delete_requires_secret_blocks_traversal_and_deletes_file(): void
    {
        Storage::disk('public')->put('feed/sample-photo.jpg', 'binary-image-data');
        $url = 'https://rentspacepurwokerto.my.id/storage/feed/sample-photo.jpg';

        $this->withHeaders([
            'Origin' => $this->webOrigin,
            'Accept' => 'application/json',
        ])->postJson('/api/rentalin-media/delete', [
            'url' => $url,
        ])->assertStatus(401);

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->secret,
        ])->postJson('/api/rentalin-media/delete', [
            'url' => 'https://rentspacepurwokerto.my.id/storage/feed/../../.env',
        ])->assertStatus(422);

        $this->withHeaders([
            'X-Api-Key' => $this->secret,
        ])->postJson('/api/rentalin-media/delete', [
            'url' => $url,
        ])->assertOk()->assertJson(['deleted' => true]);

        Storage::disk('public')->assertMissing('feed/sample-photo.jpg');
    }

    public function test_feed_page_accessible_for_all_logged_in_users_and_redirects_legacy_blacklist_route(): void
    {
        $this->get('/admin/feed')->assertRedirect('/login');

        Http::fake([
            $this->apiUrl . '*' => Http::response([
                'data' => [],
                'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => 20, 'total' => 0],
            ], 200),
        ]);

        foreach (['admin', 'staff', 'viewer'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)
                ->get('/admin/feed')
                ->assertOk()
                ->assertSee('Feed');
        }

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get('/admin/blacklist')
            ->assertRedirect('/admin/feed');
    }

    public function test_livewire_feed_create_post_uploads_media_to_feed_folder_and_sends_attachment_urls(): void
    {
        $user = User::factory()->create(['name' => 'Budi Staff', 'role' => 'staff']);

        Http::fake([
            $this->apiUrl . '*' => function (HttpClientRequest $request) {
                if ($request->method() === 'POST') {
                    return Http::response(['data' => ['id' => 99]], 201);
                }
                return Http::response([
                    'data' => [],
                    'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => 20, 'total' => 0],
                ], 200);
            },
        ]);

        $file = UploadedFile::fake()->image('foto-unit.jpg', 200, 200);

        Livewire::actingAs($user)
            ->test(Feed::class)
            ->set('body', 'Stok iPhone 15 Pro baru datang!')
            ->set('uploads', [$file])
            ->call('createPost')
            ->assertSet('flashError', null)
            ->assertSet('flashSuccess', 'Postingan berhasil dibagikan.');

        Http::assertSent(function (HttpClientRequest $request) {
            if ($request->method() !== 'POST') {
                return false;
            }
            $data = $request->data();
            return $request->url() === $this->apiUrl
                && $request->hasHeader('Authorization', 'Bearer ' . $this->secret)
                && ($data['source'] ?? null) === 'rentspace'
                && ($data['author_name'] ?? null) === 'Budi Staff'
                && ($data['body'] ?? null) === 'Stok iPhone 15 Pro baru datang!'
                && count($data['attachment_urls'] ?? []) === 1
                && str_starts_with($data['attachment_urls'][0]['url'] ?? '', 'https://rentspacepurwokerto.my.id/storage/feed/');
        });

        $this->assertCount(1, Storage::disk('public')->files('feed'));
    }

    public function test_large_portrait_image_is_auto_compressed_to_under_200kb_preserving_aspect_ratio(): void
    {
        // Buat foto portrait ber-noise 1200x1800 (> 400 KB raw PNG) agar benar-benar terkompres
        $tmpPath = tempnam(sys_get_temp_dir(), 'feed_portrait_') . '.png';
        $img = imagecreatetruecolor(1200, 1800);
        for ($y = 0; $y < 1800; $y += 6) {
            for ($x = 0; $x < 1200; $x += 6) {
                $color = imagecolorallocate($img, ($x * 7 + $y) % 256, ($y * 5) % 256, ($x + $y * 3) % 256);
                imagefilledrectangle($img, $x, $y, $x + 5, $y + 5, $color);
            }
        }
        imagepng($img, $tmpPath, 0);
        imagedestroy($img);

        $this->assertGreaterThan(300 * 1024, filesize($tmpPath));

        $uploaded = new UploadedFile($tmpPath, 'portrait-hp.png', 'image/png', null, true);

        $res = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->secret,
            'Accept' => 'application/json',
        ])->post('/api/rentalin-media/upload', [
            'file' => $uploaded,
        ]);

        $res->assertStatus(201);
        $sizeBytes = (int) $res->json('size_bytes');
        $this->assertLessThanOrEqual(204800, $sizeBytes, "Expected compressed image <= 200KB, got {$sizeBytes} bytes");

        $url = (string) $res->json('url');
        $relative = ltrim(substr((string) parse_url($url, PHP_URL_PATH), strlen('/storage/')), '/');
        $storedBinary = Storage::disk('public')->get($relative);
        $info = getimagesizefromstring($storedBinary);

        $this->assertNotFalse($info);
        // Rasio portrait 1200:1800 (2:3) harus tetap terjaga
        $this->assertLessThan($info[1], $info[0]);
        $this->assertEqualsWithDelta(1200 / 1800, $info[0] / $info[1], 0.02);

        @unlink($tmpPath);
    }

    public function test_feed_composer_is_closed_by_default_and_opens_on_plus_action(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        Http::fake([
            $this->apiUrl . '*' => Http::response([
                'data' => [],
                'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => 20, 'total' => 0],
            ], 200),
        ]);

        Livewire::actingAs($user)
            ->test(Feed::class)
            ->assertSet('showComposer', false)
            ->assertDontSee('Postingan Baru')
            ->call('openComposer')
            ->assertSet('showComposer', true)
            ->assertSee('Postingan Baru')
            ->call('closeComposer')
            ->assertSet('showComposer', false);
    }

    public function test_livewire_feed_create_post_rolls_back_local_files_on_api_failure(): void
    {
        $user = User::factory()->create(['name' => 'Budi Staff', 'role' => 'staff']);

        Http::fake([
            $this->apiUrl . '*' => function (HttpClientRequest $request) {
                if ($request->method() === 'POST') {
                    return Http::response(['message' => 'Server Feed bermasalah'], 500);
                }
                return Http::response([
                    'data' => [],
                    'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => 20, 'total' => 0],
                ], 200);
            },
        ]);

        Livewire::actingAs($user)
            ->test(Feed::class)
            ->set('body', 'Test rollback')
            ->set('uploads', [UploadedFile::fake()->image('should-rollback.jpg')])
            ->call('createPost')
            ->assertSet('flashError', 'Server Feed bermasalah');

        $this->assertCount(0, Storage::disk('public')->files('feed'));
    }

    public function test_livewire_feed_delete_permissions_and_local_media_cleanup(): void
    {
        Storage::disk('public')->put('feed/abc-photo.jpg', 'img-data');

        $postsPayload = [
            [
                'id' => 10,
                'source' => 'rentspace',
                'author_name' => 'Staff A',
                'author_role' => 'staff',
                'author_branch' => 'RentSpace Purwokerto',
                'body' => 'Postingan staff A',
                'attachments' => [
                    [
                        'url' => 'https://rentspacepurwokerto.my.id/storage/feed/abc-photo.jpg',
                        'filename' => 'photo.jpg',
                        'mime_type' => 'image/jpeg',
                        'size_bytes' => 8,
                    ],
                ],
                'comments' => [],
                'created_at' => now()->toIso8601String(),
            ],
            [
                'id' => 11,
                'source' => 'rentalin',
                'author_name' => 'Admin Rentalin',
                'author_role' => 'Administrator',
                'author_branch' => 'Semua Cabang',
                'body' => 'Postingan dari Rentalin',
                'attachments' => [],
                'comments' => [],
                'created_at' => now()->toIso8601String(),
            ],
        ];

        Http::fake([
            $this->apiUrl . '/10' => Http::response(['deleted' => true], 200),
            $this->apiUrl . '/11' => Http::response(['deleted' => true], 200),
            $this->apiUrl . '*' => Http::response([
                'data' => $postsPayload,
                'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => 20, 'total' => 2],
            ], 200),
        ]);

        $staffB = User::factory()->create(['name' => 'Staff B', 'role' => 'staff']);
        Livewire::actingAs($staffB)
            ->test(Feed::class)
            ->call('deletePost', '10')
            ->assertSet('flashError', 'Anda tidak memiliki izin untuk menghapus postingan ini.');
        Storage::disk('public')->assertExists('feed/abc-photo.jpg');

        $admin = User::factory()->create(['name' => 'Owner Admin', 'role' => 'admin']);
        Livewire::actingAs($admin)
            ->test(Feed::class)
            ->call('deletePost', '11')
            ->assertSet('flashError', 'Anda tidak memiliki izin untuk menghapus postingan ini.');

        Livewire::actingAs($admin)
            ->test(Feed::class)
            ->call('deletePost', '10')
            ->assertSet('flashSuccess', 'Postingan berhasil dihapus.');

        Storage::disk('public')->assertMissing('feed/abc-photo.jpg');
    }

    public function test_livewire_feed_add_comment_sends_payload_to_rentalin(): void
    {
        $staff = User::factory()->create(['name' => 'Citra', 'role' => 'staff']);

        Http::fake([
            $this->apiUrl . '/5/comments' => Http::response(['data' => ['id' => 1]], 201),
            $this->apiUrl . '*' => Http::response([
                'data' => [
                    [
                        'id' => 5,
                        'source' => 'rentalin',
                        'author_name' => 'Andera',
                        'body' => 'Halo tim!',
                        'comments' => [],
                    ],
                ],
                'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => 20, 'total' => 1],
            ], 200),
        ]);

        Livewire::actingAs($staff)
            ->test(Feed::class)
            ->set('commentBodies.5', 'Siap, mantap!')
            ->call('addComment', '5')
            ->assertSet('commentBodies.5', '');

        Http::assertSent(function (HttpClientRequest $request) {
            return $request->method() === 'POST'
                && $request->url() === $this->apiUrl . '/5/comments'
                && ($request->data()['source'] ?? null) === 'rentspace'
                && ($request->data()['author_name'] ?? null) === 'Citra'
                && ($request->data()['body'] ?? null) === 'Siap, mantap!';
        });
    }

    public function test_livewire_feed_search_matches_caption_and_comments(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        Http::fake([
            $this->apiUrl . '*' => Http::response([
                'data' => [
                    [
                        'id' => 1,
                        'source' => 'rentalin',
                        'author_name' => 'Andera',
                        'body' => 'Promo sewa iPhone 16 Pro akhir tahun',
                        'comments' => [],
                    ],
                    [
                        'id' => 2,
                        'source' => 'rentspace',
                        'author_name' => 'Budi',
                        'body' => 'Update stok baterai aman',
                        'comments' => [
                            ['author_name' => 'Citra', 'body' => 'Mantap ready'],
                        ],
                    ],
                ],
                'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => 50, 'total' => 2],
            ], 200),
        ]);

        Livewire::actingAs($user)
            ->test(Feed::class)
            ->set('search', 'iphone 16')
            ->assertSee('Promo sewa iPhone 16 Pro akhir tahun')
            ->assertDontSee('Update stok baterai aman')
            ->set('search', 'mantap ready')
            ->assertSee('Update stok baterai aman')
            ->assertDontSee('Promo sewa iPhone 16 Pro akhir tahun');
    }

    public function test_livewire_feed_edit_post_updates_caption_attachments_and_cleans_removed_media(): void
    {
        Storage::disk('public')->put('feed/old-pic.jpg', 'old-img');
        $oldUrl = 'https://rentspacepurwokerto.my.id/storage/feed/old-pic.jpg';

        $staff = User::factory()->create(['name' => 'Staff A', 'role' => 'staff']);

        Http::fake([
            $this->apiUrl . '/21' => function (HttpClientRequest $request) {
                if ($request->method() === 'PATCH') {
                    return Http::response(['data' => ['id' => 21]], 200);
                }
                return Http::response(['data' => []], 200);
            },
            $this->apiUrl . '*' => Http::response([
                'data' => [
                    [
                        'id' => 21,
                        'source' => 'rentspace',
                        'author_name' => 'Staff A',
                        'body' => 'Caption lama',
                        'attachments' => [
                            [
                                'url' => $oldUrl,
                                'filename' => 'old-pic.jpg',
                                'mime_type' => 'image/jpeg',
                                'size_bytes' => 7,
                            ],
                        ],
                        'comments' => [],
                    ],
                ],
                'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => 20, 'total' => 1],
            ], 200),
        ]);

        Livewire::actingAs($staff)
            ->test(Feed::class)
            ->call('openEditModal', '21')
            ->assertSet('editBody', 'Caption lama')
            ->set('editBody', 'Caption baru yang sudah diedit')
            ->call('removeEditExistingAttachment', 0)
            ->set('editUploads', [UploadedFile::fake()->image('new-pic.jpg', 200, 200)])
            ->call('updatePost')
            ->assertSet('editingPostId', null)
            ->assertSet('flashSuccess', 'Postingan berhasil diperbarui.');

        Http::assertSent(function (HttpClientRequest $request) {
            return $request->method() === 'PATCH'
                && $request->url() === $this->apiUrl . '/21'
                && ($request->data()['body'] ?? null) === 'Caption baru yang sudah diedit'
                && count($request->data()['attachment_urls'] ?? []) === 1
                && str_contains($request->data()['attachment_urls'][0]['url'] ?? '', 'new-pic');
        });

        Storage::disk('public')->assertMissing('feed/old-pic.jpg');
    }
}
