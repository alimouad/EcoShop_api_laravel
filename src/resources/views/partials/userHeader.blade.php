<header class="sticky top-0 z-50 flex items-center justify-between border-b border-zinc-900/10 bg-white/80 px-10 py-8 backdrop-blur-md">
    <div class="flex items-center gap-10">
        <div class="flex items-center gap-6">
            <div class="group flex flex-col gap-1.5 cursor-pointer">
                <div class="h-0.5 w-8 bg-zinc-900 transition-all group-hover:w-5"></div>
                <div class="h-0.5 w-8 bg-zinc-900"></div>
            </div>
            <h1 class="text-2xl font-black uppercase tracking-tighter text-zinc-900">
                Promax<span class="text-zinc-300">™</span>
            </h1>
        </div>

        <nav class="hidden items-center gap-10 text-[10px] font-black uppercase tracking-[0.3em] text-zinc-400 lg:flex">
            <a href="#" class="transition hover:text-zinc-900 hover:tracking-[0.4em]">The Archive</a>
            <a href="#" class="transition hover:text-zinc-900 hover:tracking-[0.4em]">New Arrivals</a>
            <a href="#" class="transition hover:text-zinc-900 hover:tracking-[0.4em]">Tech Spec</a>
            <a href="#" class="transition hover:text-zinc-900 hover:tracking-[0.4em]">Collaborations</a>
        </nav>
    </div>

    <div class="flex items-center gap-8 text-zinc-900">
        <button class="transition hover:scale-110">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </button>
        
        <div class="group relative cursor-pointer">
            <div class="flex items-center gap-2">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span class="text-[11px] font-black underline underline-offset-4 group-hover:text-zinc-500">
                    BAG ({{ $cartCount ?? 0 }})
                </span>
            </div>
        </div>

        @auth
            <a href="/account" class="rounded-full bg-zinc-100 p-2 transition hover:bg-zinc-200">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </a>
        @else
            <a href="/login" class="text-[10px] font-black uppercase tracking-widest text-zinc-900 transition hover:opacity-50">
                Sign In
            </a>
        @endauth
    </div>
</header>