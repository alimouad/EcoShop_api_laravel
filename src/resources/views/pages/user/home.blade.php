@extends('layouts.userLayout')

@section('content')
    @php
        $categories = $products->pluck('category.name')->filter()->unique()->values();
        $featured = $products->first();
        $others = $products->slice(1);
        $totalStock = $products->sum('stock');
        // Clean high-res placeholder
        $fallbackImage = 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?q=80&w=1000';
    @endphp

    <style>
        /* Editorial Typography */
        .showroom-title {
            font-family: 'Inter', sans-serif;
            font-weight: 900;
            line-height: 0.85;
            letter-spacing: -0.05em;
        }

        /* Smooth Reveal Animation */
        .card-reveal {
            animation: revealUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes revealUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Custom scrollbar for category bar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <div class="bg-white">
        <header class="relative border-b border-zinc-900 bg-[#f6f5f2] px-6 py-16 lg:px-16 lg:py-24">
            <div class="relative flex flex-col gap-12 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <div class="mb-6 flex items-center gap-3">
                        <span class="h-px w-10 bg-zinc-900"></span>
                        <p class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-400">Database Archive v1.0</p>
                    </div>
                    <h2 class="showroom-title text-7xl uppercase text-zinc-900 lg:text-9xl">
                        Product<br>
                        <span class="text-zinc-300">Showroom</span>
                    </h2>
                </div>

                <div
                    class="flex w-full max-w-sm divide-x divide-zinc-900/10 border border-zinc-900/10 bg-white/50 backdrop-blur-sm">
                    <div class="flex-1 p-6">
                        <p class="text-[9px] font-bold uppercase tracking-widest text-zinc-400">Total Items</p>
                        <p class="mt-1 text-3xl font-black tracking-tighter text-zinc-900">{{ $products->count() }}</p>
                    </div>
                    <div class="flex-1 p-6 text-right">
                        <p class="text-[9px] font-bold uppercase tracking-widest text-zinc-400">In Stock</p>
                        <p class="mt-1 text-3xl font-black tracking-tighter text-zinc-900">{{ $totalStock }}</p>
                    </div>
                </div>
            </div>
        </header>

        <nav class="sticky top-0 z-30 border-b border-zinc-200 bg-white/80 backdrop-blur-md">
            <div class="flex items-center gap-8 overflow-x-auto px-6 py-4 no-scrollbar lg:px-16">
                <span class="text-[9px] font-black uppercase tracking-[0.3em] text-zinc-900">Filter:</span>
                <div class="flex gap-6">
                    <a href="#"
                        class="text-[10px] font-bold uppercase tracking-widest text-zinc-900 border-b-2 border-zinc-900 pb-1">All
                        Collections</a>
                    @foreach ($categories as $category)
                        <a href="#"
                            class="text-[10px] font-bold uppercase tracking-widest text-zinc-400 transition hover:text-zinc-900">{{ $category }}</a>
                    @endforeach
                </div>
            </div>
        </nav>

        @if ($products->isEmpty())
            <section class="flex min-h-[400px] flex-col items-center justify-center p-20">
                <div class="mb-4 h-12 w-px bg-zinc-200"></div>
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-zinc-400">Catalog Empty</p>
            </section>
        @else
            <section class="grid grid-cols-1 border-b border-zinc-200 lg:grid-cols-12">
                @if ($featured)
                    <article
                        class="card-reveal group relative flex flex-col border-b border-zinc-200 lg:col-span-5 lg:border-b-0 lg:border-r">
                        <div class="relative aspect-[4/5] overflow-hidden bg-zinc-100">
                            <img src="{{ $featured->image_url ?: $fallbackImage }}" alt="{{ $featured->name }}"
                                class="h-full w-full object-cover grayscale transition duration-[1.5s] ease-out group-hover:scale-110 group-hover:grayscale-0">
                            <div
                                class="absolute top-8 left-8 bg-zinc-900 px-3 py-1 text-[9px] font-bold uppercase tracking-widest text-white">
                                Featured Piece
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-8 lg:p-12">
                            <div class="space-y-6">
                                <span class="text-[10px] font-black uppercase tracking-[0.3em] text-zinc-300">
                                    {{ $featured->category?->name ?? 'New Arrival' }}
                                </span>
                                <h3
                                    class="text-4xl font-black uppercase leading-[0.85] tracking-tighter text-zinc-900 lg:text-6xl">
                                    {{ $featured->name }}
                                </h3>
                                <p class="max-w-md text-sm leading-relaxed text-zinc-500">
                                    {{ $featured->description }}
                                </p>
                            </div>

                            <div class="mt-12 flex items-end justify-between border-t border-zinc-100 pt-8">
                                <div>
                                    <p class="text-[9px] font-bold uppercase tracking-widest text-zinc-300">Investment</p>
                                    <p class="text-4xl font-black tracking-tighter text-zinc-900">
                                        ${{ number_format($featured->price, 2) }}</p>
                                </div>
                                <button
                                    class="bg-zinc-900 px-8 py-4 text-[10px] font-black uppercase tracking-widest text-white transition hover:bg-red-600">
                                    Purchase
                                </button>
                            </div>
                        </div>
                    </article>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:col-span-7">
                    @foreach ($others as $product)
                        <article
                            class="card-reveal group flex flex-col border-b border-zinc-100 p-0 transition-all duration-500 hover:bg-[#fafafa]"
                            style="animation-delay: {{ $loop->index * 60 }}ms;">

                            <div class="relative aspect-[4/3] overflow-hidden px-8 pt-8">
                                <img src="{{ $fallbackImage }}" alt="{{ $product->name }}"
                                    class="h-full w-full object-cover grayscale transition duration-700 group-hover:scale-105 group-hover:grayscale-0"
                                    loading="lazy">
                            </div>

                            <div class="flex flex-1 flex-col p-8">
                                <div class="mb-4 flex items-center justify-between">
                                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-300">
                                        {{ $product->category?->name ?? 'Standard' }}
                                    </span>
                                    <span class="text-[9px] font-mono text-zinc-200">/0{{ $loop->iteration + 1 }}</span>
                                </div>

                                <h4 class="text-xl font-black uppercase leading-none tracking-tighter text-zinc-900">
                                    {{ $product->name }}</h4>

                                <p
                                    class="mt-4 text-[11px] leading-relaxed text-zinc-400 opacity-0 transition-opacity duration-500 group-hover:opacity-100">
                                    {{ Str::limit($product->description, 80) }}
                                </p>

                                <div class="mt-auto pt-8 flex items-center justify-between">
                                    <span
                                        class="text-xl font-black tracking-tighter text-zinc-900">${{ number_format($product->price, 2) }}</span>
                                    <div class="h-1 w-12 bg-zinc-100 overflow-hidden">
                                        <div class="h-full bg-zinc-900 transition-all duration-1000 w-0 group-hover:w-full">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    
@endsection
