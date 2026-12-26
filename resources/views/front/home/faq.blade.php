@php
    $faqRaw = \App\Models\Setting::getVal('about_faq_items', '[]');
    $faqItems = json_decode($faqRaw, true) ?: [];
@endphp

@if(count($faqItems) > 0)
<section id="faq" class="mt-14 mb-12 scroll-mt-24">
    <div class="mb-6">
        <p class="text-[11px] font-bold uppercase tracking-widest text-primary mb-1">Tanya Jawab</p>
        <h2 class="text-[21px] sm:text-[34px] font-black tracking-tight text-foreground leading-tight">FAQ</h2>
    </div>

    <div class="rs-card divide-y divide-border overflow-hidden" x-data="{ active: 0 }">
        @foreach($faqItems as $index => $item)
            <div>
                <button type="button"
                    @click="active = active === {{ $index }} ? null : {{ $index }}"
                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left hover:bg-muted/40 transition-colors">
                    <span class="text-[16px] font-bold text-foreground leading-snug">{{ $item['question'] ?? '' }}</span>
                    <svg class="h-4 w-4 shrink-0 text-muted-foreground transition-transform duration-200"
                        :class="active === {{ $index }} ? 'rotate-180 text-primary' : ''"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div x-cloak x-show="active === {{ $index }}"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="px-5 pb-4 text-[13px] sm:text-[15px] text-muted-foreground whitespace-pre-line leading-relaxed">
                    {{ $item['answer'] ?? '' }}
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
