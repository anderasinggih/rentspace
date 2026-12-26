{{-- Stats Section (Clean Apple / Shadcn Metrics Card) --}}
<div class="max-w-4xl mx-auto mt-10 mb-8">
    <div class="grid grid-cols-3 divide-x divide-border bg-card border border-border shadow-md rounded-2xl overflow-hidden">
        <!-- Total Transaksi -->
        <div class="group relative flex flex-col items-center text-center px-1 sm:px-4 py-4 sm:py-6 transition-all duration-200 hover:bg-muted/50 cursor-default" 
             data-haptic="light"
             x-data="{ 
                 target: {{ $statsTotalRentals }}, 
                 display: '0', 
                 format(val) {
                     if (val >= 1000) return (val/1000).toFixed(1).replace('.0', '') + 'K';
                     return Math.floor(val);
                 },
                 run() { 
                     let start = null;
                     const duration = 2000;
                     const animate = (timestamp) => {
                         if (!start) start = timestamp;
                         const progress = timestamp - start;
                         const easeOut = 1 - Math.pow(1 - Math.min(progress / duration, 1), 3);
                         this.display = this.format(easeOut * this.target);
                         if (progress < duration) requestAnimationFrame(animate);
                     };
                     requestAnimationFrame(animate);
                 } 
             }" x-intersect.once="run()">
            <span class="text-[11px] font-bold text-muted-foreground uppercase tracking-wider mb-1">Transaksi</span>
            <span class="text-[21px] sm:text-[34px] font-black text-foreground tabular-nums leading-none"><span x-text="display"></span><span class="text-primary ml-0.5">+</span></span>
        </div>

        <!-- Pelanggan -->
        <div class="group relative flex flex-col items-center text-center px-1 sm:px-4 py-4 sm:py-6 transition-all duration-200 hover:bg-muted/50 cursor-default" 
             data-haptic="light"
             x-data="{ 
                 target: {{ $statsTotalUsers }}, 
                 display: '0', 
                 format(val) {
                     if (val >= 1000) return (val/1000).toFixed(1).replace('.0', '') + 'K';
                     return Math.floor(val);
                 },
                 run() { 
                     let start = null;
                     const duration = 2200;
                     const animate = (timestamp) => {
                         if (!start) start = timestamp;
                         const progress = timestamp - start;
                         const easeOut = 1 - Math.pow(1 - Math.min(progress / duration, 1), 3);
                         this.display = this.format(easeOut * this.target);
                         if (progress < duration) requestAnimationFrame(animate);
                     };
                     requestAnimationFrame(animate);
                 } 
             }" x-intersect.once="run()">
            <span class="text-[11px] font-bold text-muted-foreground uppercase tracking-wider mb-1">Pelanggan</span>
            <span class="text-[21px] sm:text-[34px] font-black text-foreground tabular-nums leading-none"><span x-text="display"></span><span class="text-primary ml-0.5">+</span></span>
        </div>

        <!-- Jam Disewa -->
        <div class="group relative flex flex-col items-center text-center px-1 sm:px-4 py-4 sm:py-6 transition-all duration-200 hover:bg-muted/50 cursor-default" 
             data-haptic="light"
             x-data="{ 
                 target: {{ $statsTotalHours }}, 
                 display: '0', 
                 format(val) {
                     if (val >= 1000) return (val/1000).toFixed(1).replace('.0', '') + 'K';
                     return Math.floor(val);
                 },
                 run() { 
                     let start = null;
                     const duration = 2500;
                     const animate = (timestamp) => {
                         if (!start) start = timestamp;
                         const progress = timestamp - start;
                         const easeOut = 1 - Math.pow(1 - Math.min(progress / duration, 1), 3);
                         this.display = this.format(easeOut * this.target);
                         if (progress < duration) requestAnimationFrame(animate);
                     };
                     requestAnimationFrame(animate);
                 } 
             }" x-intersect.once="run()">
            <span class="text-[11px] font-bold text-muted-foreground uppercase tracking-wider mb-1">Jam Disewa</span>
            <span class="text-[21px] sm:text-[34px] font-black text-foreground tabular-nums leading-none"><span x-text="display"></span><span class="text-primary ml-0.5">+</span></span>
        </div>
    </div>
</div>
