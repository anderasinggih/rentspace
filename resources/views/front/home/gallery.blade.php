@php
    $galleryRaw = \App\Models\Setting::getVal('landing_gallery', '[]');
    $galleryPhotos = json_decode($galleryRaw, true) ?: [];
@endphp

@if(count($galleryPhotos) > 0)
<section id="galeri" class="mt-14 mb-12 scroll-mt-24" x-data="{ lightboxSrc: null }">
    <div class="mb-6">
        <p class="text-[11px] font-bold uppercase tracking-widest text-primary mb-1">Dokumentasi</p>
        <h2 class="text-[21px] sm:text-[34px] font-black tracking-tight text-foreground leading-tight">Galeri Unit</h2>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
        @foreach($galleryPhotos as $photo)
            @php
                $src = '/uploads/gallery/' . ltrim((string) $photo, '/');
            @endphp
            <button type="button"
                @click="lightboxSrc = '{{ $src }}'"
                class="group relative aspect-square rounded-2xl overflow-hidden border border-border bg-card shadow-md hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary">
                <img src="{{ $src }}"
                     alt="Galeri Rent Space"
                     loading="lazy"
                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
            </button>
        @endforeach
    </div>

    <!-- Lightbox Preview -->
    <div x-cloak x-show="lightboxSrc" x-transition.opacity
         @click="lightboxSrc = null"
         @keydown.escape.window="lightboxSrc = null"
         class="fixed inset-0 z-[100] bg-black/85 backdrop-blur-sm flex items-center justify-center p-4">
        <button type="button" @click="lightboxSrc = null"
            class="absolute top-5 right-5 h-10 w-10 rounded-full bg-white/15 text-white flex items-center justify-center hover:bg-white/25 transition-colors text-xl leading-none">
            &times;
        </button>
        <img :src="lightboxSrc" alt="Preview Galeri" @click.stop
             class="max-w-full max-h-[85vh] rounded-2xl shadow-2xl object-contain">
    </div>
</section>
@endif
