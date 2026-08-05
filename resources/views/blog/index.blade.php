@extends('layouts.app')

@section('title', 'Blog BYD HAKA Kendari — Tips & Info Mobil Listrik')
@section('meta_description', 'Tips, berita, dan info seputar mobil listrik BYD di Kendari. Panduan charging, perawatan, dan review model terbaru.')

@section('content')

{{-- HEADER --}}
<section class="bg-white pt-10 md:pt-14 pb-8 md:pb-10">
    <div class="max-w-6xl mx-auto px-5 md:px-6">

        <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] px-3 py-1.5 rounded mb-4 md:mb-5"
              style="background-color:#fef2f2; color:#e4232b;">
            Jurnal
        </span>

        <h1 class="font-display text-3xl md:text-5xl font-extrabold tracking-tight text-neutral-900 mb-3 md:mb-4">
            Jurnal BYD HAKA Kendari
        </h1>

        <p class="text-base md:text-lg text-neutral-500 max-w-xl leading-relaxed">
            Tips, berita, dan info seputar mobil listrik BYD untuk warga Sulawesi Tenggara.
        </p>

    </div>
</section>

@if($posts->isEmpty() && !isset($featured))

    <section class="bg-white pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-5 md:px-6">
            <div class="text-center py-16 md:py-20 rounded-2xl border border-neutral-200 bg-neutral-50">
                <p class="text-neutral-500">Belum ada artikel.</p>
            </div>
        </div>
    </section>

@else

    {{-- FEATURED --}}
    @isset($featured)
        @if($featured)
        <section class="bg-white pb-10 md:pb-14">
            <div class="max-w-6xl mx-auto px-5 md:px-6">
                <a href="{{ route('blog.show', $featured) }}"
                   class="group grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-8 lg:gap-12 items-center">

                    <div class="rounded-2xl overflow-hidden bg-neutral-100 relative h-[220px] md:h-[340px]">
                        <span class="absolute top-4 left-4 z-10 inline-block text-[10px] md:text-[11px] font-bold uppercase tracking-[0.15em] px-3 py-1.5 rounded-full"
                              style="background-color:#e4232b; color:#f2f1ec;">
                            Terbaru
                        </span>
                        @if($featured->featured_image)
                            <img src="{{ asset('storage/' . $featured->featured_image) }}"
                                 alt="{{ $featured->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @endif
                    </div>

                    <div>
                        @if($featured->category)
                            <span class="inline-block text-[11px] font-bold uppercase tracking-[0.15em] px-2.5 py-1 rounded mb-3 md:mb-4"
                                  style="background-color:#fef2f2; color:#e4232b;">
                                {{ $featured->category->name }}
                            </span>
                        @endif

                        <h2 class="font-display text-xl md:text-4xl font-extrabold tracking-tight text-neutral-900 leading-tight mb-3 md:mb-4 group-hover:opacity-60 transition-opacity">
                            {{ $featured->title }}
                        </h2>

                        @if($featured->excerpt)
                            <p class="text-sm md:text-base text-neutral-500 leading-relaxed mb-4 md:mb-5">
                                {{ Str::words(strip_tags($featured->excerpt), 28, '...') }}
                            </p>
                        @endif

                        <div class="text-sm text-neutral-400">
                            {{ $featured->published_at?->translatedFormat('d F Y') }}
                            <span class="mx-2 text-neutral-300">·</span>
                            {{ $featured->views }}x dibaca
                        </div>
                    </div>

                </a>
            </div>
        </section>
        @endif
    @endisset

    {{-- GRID ARTIKEL --}}
    @if($posts->isNotEmpty())
    <section class="bg-white pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-5 md:px-6">

            @isset($featured)
                <div class="mb-8 md:mb-10 pt-8 md:pt-10" style="border-top:1px solid #f0f0f0;">
                    <h2 class="font-display text-lg md:text-xl font-extrabold tracking-tight text-neutral-900">
                        Artikel Lainnya
                    </h2>
                </div>
            @endisset

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 md:gap-8">
                @foreach($posts as $post)
                    <a href="{{ route('blog.show', $post) }}" class="group block">

                        <div class="bg-neutral-100 rounded-2xl overflow-hidden mb-4 md:mb-5 h-[190px] md:h-[210px]">
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}"
                                     alt="{{ $post->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @endif
                        </div>

                        @if($post->category)
                            <span class="inline-block text-[11px] font-bold uppercase tracking-[0.15em] px-2.5 py-1 rounded mb-3"
                                  style="background-color:#fef2f2; color:#e4232b;">
                                {{ $post->category->name }}
                            </span>
                        @endif

                        <h2 class="font-display text-lg font-extrabold tracking-tight text-neutral-900 leading-snug mb-2 group-hover:opacity-60 transition-opacity">
                            {{ $post->title }}
                        </h2>

                        @if($post->excerpt)
                            <p class="text-sm text-neutral-500 leading-relaxed">
                                {{ Str::words(strip_tags($post->excerpt), 18, '...') }}
                            </p>
                        @endif

                        <p class="text-xs text-neutral-400 mt-3">
                            {{ $post->published_at?->translatedFormat('d F Y') }}
                        </p>

                    </a>
                @endforeach
            </div>

            @if($posts->hasPages())
                <div class="mt-10 md:mt-14">
                    {{ $posts->links() }}
                </div>
            @endif

        </div>
    </section>
    @endif

@endif

@endsection