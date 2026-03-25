<footer class="border-t border-zinc-900 bg-zinc-900 px-6 py-24 lg:px-20">
    <div class="flex flex-col items-start justify-between gap-16 lg:flex-row lg:items-end">
        <div>
            <div class="mb-8 flex items-center gap-4">
                <span class="h-px w-12 bg-zinc-500"></span>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-500">End of Archive</p>
            </div>
            <h2 class="text-7xl font-black uppercase leading-[0.8] tracking-tighter text-white lg:text-[140px]">
                PROMAX<span class="text-zinc-700">™</span>
            </h2>
        </div>

        <div class="flex flex-col items-start gap-8 lg:items-end lg:text-right">
            <p class="max-w-xs text-[11px] leading-relaxed tracking-widest text-zinc-500 uppercase">
                Securely handled by Laravel Sanctum. <br>
                All rights reserved — {{ date('Y') }}
            </p>
            <button
                class="border border-white/20 px-10 py-4 text-[10px] font-black uppercase tracking-[0.3em] text-white transition hover:bg-white hover:text-black">
                Back to top
            </button>
        </div>
    </div>
</footer>
