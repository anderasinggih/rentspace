<div class="w-full py-2 sm:py-4 space-y-4">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-foreground">Feed</h1>

        <div class="flex items-center gap-2">
            <button type="button" wire:click="loadFeed" wire:loading.attr="disabled"
                class="h-9 w-9 inline-flex items-center justify-center rounded-full bg-muted/60 hover:bg-muted text-muted-foreground hover:text-foreground transition cursor-pointer"
                title="Segarkan">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" wire:loading.class="animate-spin" wire:target="loadFeed">
                    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>
                </svg>
            </button>

            <button type="button" wire:click="openComposer"
                class="h-9 w-9 inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground hover:opacity-90 active:scale-95 transition cursor-pointer shadow-xs"
                title="Buat Postingan">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"/><path d="M12 5v14"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if($flashSuccess)
        <div class="rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 px-3.5 py-2 text-xs font-medium flex items-center justify-between gap-2">
            <span>{{ $flashSuccess }}</span>
            <button type="button" wire:click="$set('flashSuccess', null)" class="opacity-60 hover:opacity-100 cursor-pointer">&times;</button>
        </div>
    @endif

    @if($flashError || $loadError)
        <div class="rounded-xl bg-destructive/10 text-destructive px-3.5 py-2 text-xs font-medium flex items-center justify-between gap-2">
            <span>{{ $flashError ?? $loadError }}</span>
            @if($flashError)
                <button type="button" wire:click="$set('flashError', null)" class="opacity-60 hover:opacity-100 cursor-pointer">&times;</button>
            @endif
        </div>
    @endif

    {{-- Search Bar --}}
    <div class="relative">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted-foreground pointer-events-none">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" wire:model.live.debounce.350ms="search"
            placeholder="Cari caption, penulis, atau komentar..."
            class="w-full h-9 pl-9 pr-8 rounded-xl bg-card text-xs text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary">
        @if($search !== '')
            <button type="button" wire:click="$set('search', '')"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground text-sm cursor-pointer">&times;</button>
        @endif
    </div>

    {{-- Combined Feed List --}}
    <div class="rounded-2xl bg-card divide-y divide-border/30 overflow-hidden" wire:loading.class="opacity-60" wire:target="loadFeed,goToPage,search">
        @forelse($posts as $post)
            @php
                $postId = (string) ($post['id'] ?? '');
                $postSource = strtolower((string) ($post['source'] ?? 'rentalin'));
                $isRentSpace = $postSource === 'rentspace';
                $authorName = (string) ($post['author_name'] ?? 'Anonim');
                $authorRole = trim((string) ($post['author_role'] ?? ''));
                $authorBranch = trim((string) ($post['author_branch'] ?? ''));
                $subjectName = trim((string) ($post['subject_name'] ?? ''));
                $subjectPhone = trim((string) ($post['subject_phone'] ?? ''));
                $bodyText = trim((string) ($post['body'] ?? ''));
                $attachments = $this->normalizeAttachments($post);
                $comments = is_array($post['comments'] ?? null) ? $post['comments'] : [];
                $commentsCount = (int) ($post['comments_count'] ?? count($comments));
                $isCommentsOpen = !empty($openComments[$postId]);
                $canDeleteThis = $this->canDelete($post);
                $canEditThis = $this->canEdit($post);
            @endphp

            <article wire:key="feed-post-{{ $postId }}" class="p-3 sm:p-4 space-y-3">
                {{-- Author & Meta --}}
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $isRentSpace ? 'bg-primary/15 text-primary' : 'bg-amber-500/15 text-amber-600 dark:text-amber-400' }}">
                            {{ strtoupper(substr($authorName, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-xs font-semibold text-foreground truncate">{{ $authorName }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $isRentSpace ? 'bg-primary/10 text-primary' : 'bg-amber-500/10 text-amber-600 dark:text-amber-400' }}">
                                    {{ $isRentSpace ? 'RentSpace' : 'Rentalin' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 text-[11px] text-muted-foreground flex-wrap">
                                @if($authorRole !== '')
                                    <span class="capitalize">{{ $authorRole }}</span>
                                @endif
                                @if($authorBranch !== '')
                                    @if($authorRole !== '')<span>&middot;</span>@endif
                                    <span>{{ $authorBranch }}</span>
                                @endif
                                @if(!empty($post['created_at']))
                                    @if($authorRole !== '' || $authorBranch !== '')<span>&middot;</span>@endif
                                    <span>{{ $this->formatTime($post['created_at']) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($canEditThis || $canDeleteThis)
                        <div class="flex items-center gap-1 shrink-0">
                            @if($canEditThis)
                                <button type="button"
                                    wire:click="openEditModal('{{ $postId }}')"
                                    class="p-1.5 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted transition cursor-pointer"
                                    title="Edit postingan">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/></svg>
                                </button>
                            @endif

                            @if($canDeleteThis)
                                <button type="button"
                                    wire:click="deletePost('{{ $postId }}')"
                                    wire:confirm="Hapus postingan ini? File lampiran yang tersimpan di RentSpace juga akan dihapus."
                                    class="p-1.5 rounded-lg text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition cursor-pointer"
                                    title="Hapus postingan">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Optional Subject Info --}}
                @if($subjectName !== '' || $subjectPhone !== '')
                    <div class="flex items-center gap-2 flex-wrap">
                        @if($subjectName !== '')
                            <span class="px-2.5 py-0.5 rounded-lg bg-muted/60 text-foreground text-xs font-semibold">{{ $subjectName }}</span>
                        @endif
                        @if($subjectPhone !== '')
                            <span class="px-2.5 py-0.5 rounded-lg bg-muted/40 text-muted-foreground font-mono text-xs">{{ $subjectPhone }}</span>
                        @endif
                    </div>
                @endif

                {{-- Caption / Body --}}
                @if($bodyText !== '')
                    <p class="text-xs sm:text-sm text-foreground/90 leading-relaxed whitespace-pre-line break-words">{{ $bodyText }}</p>
                @endif

                {{-- Attachments (Natural Aspect Ratio, No Cropping) --}}
                @if(!empty($attachments))
                    @php
                        $images = array_values(array_filter($attachments, fn ($a) => str_starts_with($a['mime_type'], 'image/')));
                        $videos = array_values(array_filter($attachments, fn ($a) => str_starts_with($a['mime_type'], 'video/')));
                        $others = array_values(array_filter($attachments, fn ($a) => !str_starts_with($a['mime_type'], 'image/') && !str_starts_with($a['mime_type'], 'video/')));
                    @endphp

                    <div class="space-y-2.5 pt-0.5">
                        @if(!empty($images))
                            @if(count($images) === 1)
                                <button type="button" wire:click="openImagePreview('{{ e($images[0]['url']) }}', '{{ e($images[0]['filename']) }}')"
                                    class="block w-full rounded-xl overflow-hidden bg-muted/20 cursor-pointer text-left">
                                    <img src="{{ $images[0]['url'] }}" alt="{{ $images[0]['filename'] }}" loading="lazy"
                                        class="w-full h-auto max-h-[540px] object-contain mx-auto">
                                </button>
                            @else
                                <div class="grid grid-cols-2 items-start gap-2">
                                    @foreach($images as $img)
                                        <button type="button" wire:click="openImagePreview('{{ e($img['url']) }}', '{{ e($img['filename']) }}')"
                                            class="block w-full rounded-xl overflow-hidden bg-muted/20 cursor-pointer text-left">
                                            <img src="{{ $img['url'] }}" alt="{{ $img['filename'] }}" loading="lazy"
                                                class="w-full h-auto max-h-96 object-contain">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        @if(!empty($videos))
                            <div class="space-y-2">
                                @foreach($videos as $vid)
                                    <video controls preload="metadata" class="w-full rounded-xl bg-black/90 max-h-80">
                                        <source src="{{ $vid['url'] }}" type="{{ $vid['mime_type'] }}">
                                    </video>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($others))
                            <div class="flex flex-wrap gap-2">
                                @foreach($others as $doc)
                                    <a href="{{ $doc['url'] }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-muted/50 hover:bg-muted text-xs text-foreground transition max-w-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground shrink-0"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                        <span class="truncate max-w-[200px] font-medium">{{ $doc['filename'] }}</span>
                                        @if($doc['size_bytes'])
                                            <span class="text-[10px] text-muted-foreground shrink-0">{{ $this->formatBytes($doc['size_bytes']) }}</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Comment Toggle --}}
                <div class="pt-0.5">
                    <button type="button" wire:click="toggleComments('{{ $postId }}')"
                        class="inline-flex items-center gap-1.5 text-[11px] font-medium text-muted-foreground hover:text-foreground transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                        <span>{{ $commentsCount > 0 ? $commentsCount . ' Komentar' : 'Komentar' }}</span>
                    </button>
                </div>

                {{-- Comments List & Reply Form --}}
                @if($isCommentsOpen)
                    <div class="pt-2 space-y-2.5 pl-3 border-l-2 border-border/40">
                        @forelse($comments as $comment)
                            @php
                                $cSource = strtolower((string) ($comment['source'] ?? 'rentalin'));
                                $cIsRentSpace = $cSource === 'rentspace';
                            @endphp
                            <div class="space-y-0.5">
                                <div class="flex items-center gap-1.5 flex-wrap text-[11px]">
                                    <span class="font-semibold text-foreground">{{ $comment['author_name'] ?? 'User' }}</span>
                                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-semibold {{ $cIsRentSpace ? 'bg-primary/10 text-primary' : 'bg-amber-500/10 text-amber-600 dark:text-amber-400' }}">
                                        {{ $cIsRentSpace ? 'RentSpace' : 'Rentalin' }}
                                    </span>
                                    @if(!empty($comment['author_role']) || !empty($comment['author_branch']))
                                        <span class="text-muted-foreground">
                                            {{ collect([$comment['author_role'] ?? null, $comment['author_branch'] ?? null])->filter()->implode(' · ') }}
                                        </span>
                                    @endif
                                    @if(!empty($comment['created_at']))
                                        <span class="text-muted-foreground">&middot; {{ $this->formatTime($comment['created_at']) }}</span>
                                    @endif
                                </div>
                                <p class="text-xs text-foreground/90 leading-relaxed whitespace-pre-line">{{ $comment['body'] ?? '' }}</p>
                            </div>
                        @empty
                            <p class="text-[11px] text-muted-foreground">Belum ada komentar.</p>
                        @endforelse

                        <form wire:submit.prevent="addComment('{{ $postId }}')" class="flex items-center gap-2 pt-1">
                            <input type="text" wire:model="commentBodies.{{ $postId }}"
                                placeholder="Tulis komentar..."
                                class="flex-1 h-8 px-3 rounded-full bg-muted/50 text-xs text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary">
                            <button type="submit" wire:loading.attr="disabled" wire:target="addComment('{{ $postId }}')"
                                class="h-8 px-3.5 rounded-full bg-primary text-primary-foreground text-[11px] font-semibold hover:opacity-90 disabled:opacity-50 transition cursor-pointer shrink-0">
                                Kirim
                            </button>
                        </form>
                        @error("commentBodies.{$postId}")
                            <p class="text-[11px] text-destructive">{{ $message }}</p>
                        @enderror
                    </div>
                @endif
            </article>
        @empty
            <div class="py-12 px-6 text-center space-y-1">
                <p class="text-sm font-semibold text-foreground">Belum ada postingan</p>
                <p class="text-xs text-muted-foreground">
                    {{ $search !== '' ? 'Tidak ada postingan yang cocok.' : 'Klik tombol + di kanan atas untuk membuat postingan.' }}
                </p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if(($meta['last_page'] ?? 1) > 1)
        <div class="flex items-center justify-between text-xs text-muted-foreground pt-1">
            <span>Total {{ $meta['total'] ?? count($posts) }} postingan</span>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="goToPage({{ max(1, ($meta['current_page'] ?? 1) - 1) }})"
                    @disabled(($meta['current_page'] ?? 1) <= 1)
                    class="h-8 px-3 rounded-full bg-card text-foreground font-medium disabled:opacity-40 cursor-pointer">
                    Sebelumnya
                </button>
                <span class="px-2 font-medium text-foreground">{{ $meta['current_page'] ?? 1 }} / {{ $meta['last_page'] ?? 1 }}</span>
                <button type="button" wire:click="goToPage({{ ($meta['current_page'] ?? 1) + 1 }})"
                    @disabled(($meta['current_page'] ?? 1) >= ($meta['last_page'] ?? 1))
                    class="h-8 px-3 rounded-full bg-card text-foreground font-medium disabled:opacity-40 cursor-pointer">
                    Berikutnya
                </button>
            </div>
        </div>
    @endif

    {{-- Composer Modal (Dibuka lewat tombol +) --}}
    @if($showComposer)
        <div wire:click="closeComposer"
            class="fixed inset-0 bg-black/55 backdrop-blur-xs flex items-start sm:items-center justify-center pt-6 pb-24 px-3 sm:p-4"
            style="z-index: 980;">
            <form wire:submit.prevent="createPost" @click.stop
                class="w-full max-w-lg rounded-2xl bg-card p-4 sm:p-5 space-y-3.5 shadow-2xl max-h-[calc(100vh-8rem)] sm:max-h-[85vh] overflow-y-auto">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-foreground">Postingan Baru</span>
                    <button type="button" wire:click="closeComposer"
                        class="h-7 w-7 inline-flex items-center justify-center rounded-full text-muted-foreground hover:bg-muted hover:text-foreground transition cursor-pointer">
                        &times;
                    </button>
                </div>

                <textarea wire:model="body" rows="3" autofocus placeholder="Tulis caption..."
                    class="w-full px-3 py-2.5 rounded-xl bg-muted/40 text-xs sm:text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary resize-y"></textarea>
                @error('body') <p class="text-[11px] text-destructive">{{ $message }}</p> @enderror

                {{-- Preview Lampiran Sebelum Posting (Rasio Asli, Tanpa Crop) --}}
                @if(!empty($uploads))
                    <div class="space-y-2">
                        @php
                            $previewImages = [];
                            $previewOthers = [];
                            foreach ($uploads as $idx => $file) {
                                if ($this->isImageUpload($file)) {
                                    $previewImages[$idx] = $file;
                                } else {
                                    $previewOthers[$idx] = $file;
                                }
                            }
                        @endphp

                        @if(!empty($previewImages))
                            <div class="{{ count($previewImages) === 1 ? 'space-y-2' : 'grid grid-cols-2 items-start gap-2' }}">
                                @foreach($previewImages as $idx => $imgFile)
                                    <div wire:key="upload-img-{{ $idx }}" class="relative rounded-xl overflow-hidden bg-muted/30">
                                        <img src="{{ $imgFile->temporaryUrl() }}" alt="{{ $imgFile->getClientOriginalName() }}"
                                            class="w-full h-auto max-h-80 object-contain mx-auto">
                                        <button type="button" wire:click="removeUpload({{ $idx }})"
                                            class="absolute top-2 right-2 h-6 w-6 rounded-full bg-black/65 hover:bg-black/85 text-white text-xs inline-flex items-center justify-center cursor-pointer"
                                            title="Hapus foto">&times;</button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($previewOthers))
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($previewOthers as $idx => $docFile)
                                    <div wire:key="upload-doc-{{ $idx }}" class="inline-flex items-center gap-1.5 pl-2.5 pr-1.5 py-1 rounded-lg bg-muted/60 text-[11px] text-foreground max-w-full">
                                        <span class="truncate max-w-[180px]">{{ $docFile->getClientOriginalName() }}</span>
                                        <span class="text-muted-foreground shrink-0">{{ $this->formatBytes($docFile->getSize()) }}</span>
                                        <button type="button" wire:click="removeUpload({{ $idx }})"
                                            class="h-4 w-4 rounded-full hover:bg-destructive/15 hover:text-destructive inline-flex items-center justify-center cursor-pointer">&times;</button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                @error('uploads') <p class="text-[11px] text-destructive">{{ $message }}</p> @enderror
                @error('uploads.*') <p class="text-[11px] text-destructive">{{ $message }}</p> @enderror

                <div class="flex items-center justify-between gap-2 pt-1">
                    <div class="flex items-center gap-2 min-w-0">
                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-muted/50 hover:bg-muted text-xs font-medium text-muted-foreground hover:text-foreground transition cursor-pointer shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                            <span>Lampiran</span>
                            <input type="file" wire:model="newUploads" multiple class="hidden">
                        </label>
                        <span wire:loading wire:target="newUploads,uploads" class="text-[11px] text-muted-foreground truncate">Memuat preview...</span>
                        <span wire:loading.remove wire:target="newUploads,uploads" class="text-[10px] text-muted-foreground truncate">Foto otomatis dikompres ~200KB</span>
                    </div>

                    <button type="submit" wire:loading.attr="disabled" wire:target="createPost,newUploads,uploads"
                        class="h-8 px-4 rounded-full bg-primary text-primary-foreground text-xs font-semibold hover:opacity-90 disabled:opacity-50 transition cursor-pointer shrink-0">
                        <span wire:loading.remove wire:target="createPost">Posting</span>
                        <span wire:loading wire:target="createPost">Mengirim...</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Edit Post Modal --}}
    @if($editingPostId)
        <div wire:click="closeEditModal"
            class="fixed inset-0 bg-black/55 backdrop-blur-xs flex items-start sm:items-center justify-center pt-6 pb-24 px-3 sm:p-4"
            style="z-index: 980;">
            <form wire:submit.prevent="updatePost" @click.stop
                class="w-full max-w-lg rounded-2xl bg-card p-4 sm:p-5 space-y-3.5 shadow-2xl max-h-[calc(100vh-8rem)] sm:max-h-[85vh] overflow-y-auto">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-foreground">Edit Postingan</span>
                    <button type="button" wire:click="closeEditModal"
                        class="h-7 w-7 inline-flex items-center justify-center rounded-full text-muted-foreground hover:bg-muted hover:text-foreground transition cursor-pointer">
                        &times;
                    </button>
                </div>

                <textarea wire:model="editBody" rows="3" autofocus placeholder="Tulis caption..."
                    class="w-full px-3 py-2.5 rounded-xl bg-muted/40 text-xs sm:text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary resize-y"></textarea>
                @error('editBody') <p class="text-[11px] text-destructive">{{ $message }}</p> @enderror

                {{-- Lampiran Existing --}}
                @if(!empty($editExistingAttachments))
                    <div class="space-y-2">
                        <div class="grid grid-cols-2 items-start gap-2">
                            @foreach($editExistingAttachments as $idx => $att)
                                <div wire:key="edit-existing-{{ $idx }}" class="relative rounded-xl overflow-hidden bg-muted/30">
                                    @if(str_starts_with($att['mime_type'] ?? '', 'image/'))
                                        <img src="{{ $att['url'] }}" alt="{{ $att['filename'] }}"
                                            class="w-full h-auto max-h-60 object-contain mx-auto">
                                    @else
                                        <div class="p-3 pr-8 text-[11px] text-foreground truncate">{{ $att['filename'] }}</div>
                                    @endif
                                    <button type="button" wire:click="removeEditExistingAttachment({{ $idx }})"
                                        class="absolute top-2 right-2 h-6 w-6 rounded-full bg-black/65 hover:bg-black/85 text-white text-xs inline-flex items-center justify-center cursor-pointer"
                                        title="Hapus lampiran">&times;</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Lampiran Baru --}}
                @if(!empty($editUploads))
                    <div class="space-y-2">
                        <div class="grid grid-cols-2 items-start gap-2">
                            @foreach($editUploads as $idx => $file)
                                <div wire:key="edit-new-{{ $idx }}" class="relative rounded-xl overflow-hidden bg-muted/30">
                                    @if($this->isImageUpload($file))
                                        <img src="{{ $file->temporaryUrl() }}" alt="{{ $file->getClientOriginalName() }}"
                                            class="w-full h-auto max-h-60 object-contain mx-auto">
                                    @else
                                        <div class="p-3 pr-8 text-[11px] text-foreground truncate">{{ $file->getClientOriginalName() }}</div>
                                    @endif
                                    <button type="button" wire:click="removeEditUpload({{ $idx }})"
                                        class="absolute top-2 right-2 h-6 w-6 rounded-full bg-black/65 hover:bg-black/85 text-white text-xs inline-flex items-center justify-center cursor-pointer"
                                        title="Hapus lampiran">&times;</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @error('editUploads') <p class="text-[11px] text-destructive">{{ $message }}</p> @enderror
                @error('editUploads.*') <p class="text-[11px] text-destructive">{{ $message }}</p> @enderror

                <div class="flex items-center justify-between gap-2 pt-1">
                    <div class="flex items-center gap-2 min-w-0">
                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-muted/50 hover:bg-muted text-xs font-medium text-muted-foreground hover:text-foreground transition cursor-pointer shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                            <span>Tambah File</span>
                            <input type="file" wire:model="editNewUploads" multiple class="hidden">
                        </label>
                        <span wire:loading wire:target="editNewUploads,editUploads" class="text-[11px] text-muted-foreground truncate">Memuat...</span>
                    </div>

                    <button type="submit" wire:loading.attr="disabled" wire:target="updatePost,editNewUploads,editUploads"
                        class="h-8 px-4 rounded-full bg-primary text-primary-foreground text-xs font-semibold hover:opacity-90 disabled:opacity-50 transition cursor-pointer shrink-0">
                        <span wire:loading.remove wire:target="updatePost">Simpan</span>
                        <span wire:loading wire:target="updatePost">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Image Lightbox --}}
    @if($previewImageUrl)
        <div wire:click="closeImagePreview"
            class="fixed inset-0 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4"
            style="z-index: 990;">
            <div class="relative max-w-3xl max-h-[85vh] flex flex-col items-center gap-2" @click.stop>
                <img src="{{ $previewImageUrl }}" alt="{{ $previewImageName }}"
                    class="max-h-[78vh] max-w-full rounded-xl object-contain">
                <div class="flex items-center gap-3 text-xs text-white/80">
                    @if($previewImageName)
                        <span class="truncate max-w-xs">{{ $previewImageName }}</span>
                    @endif
                    <a href="{{ $previewImageUrl }}" target="_blank" rel="noopener noreferrer" class="underline text-white">Buka asli</a>
                    <button type="button" wire:click="closeImagePreview" class="px-2.5 py-1 rounded-full bg-white/15 hover:bg-white/25 text-white cursor-pointer">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
