@extends('layouts.app')

@section('title', $post->seo_title)
@section('meta_description', $post->seo_description)
@section('og_type', 'article')
@section('og_image', $post->featured_image ? asset('storage/' . $post->featured_image) : asset('images/hero-1.jpg'))

@php
    $waNumber = '6285241670847';
@endphp

@section('content')
<article class="max-w-2xl mx-auto px-5 pt-9 md:pt-14 pb-8 md:pb-10">

    <nav class="text-xs md:text-sm text-neutral-400 mb-5 md:mb-6">
        <a href="{{ route('blog.index') }}" class="hover:text-red-600 transition">Blog</a>
        <span class="mx-2 text-neutral-300">/</span>
        <span class="text-neutral-500">{{ $post->category?->name }}</span>
    </nav>

    @if($post->category)
        <span class="inline-block text-[11px] font-bold uppercase tracking-[0.15em] px-2.5 py-1 rounded mb-4 md:mb-5"
              style="background-color:#fef2f2; color:#e4232b;">
            {{ $post->category->name }}
        </span>
    @endif

    <h1 class="font-display text-2xl md:text-4xl font-extrabold leading-tight tracking-tight text-neutral-900 mb-4 md:mb-5">
        {{ $post->title }}
    </h1>

    @if($post->excerpt)
        <p class="text-base md:text-lg text-neutral-500 leading-relaxed mb-6 md:mb-7">{{ $post->excerpt }}</p>
    @endif

    <div class="flex items-center gap-3 pb-6 md:pb-7" style="border-bottom:1px solid #f0f0f0;">
        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold shrink-0"
             style="background-color:#e4232b; color:#f2f1ec;">
            BYD
        </div>
        <div>
            <p class="text-sm font-semibold text-neutral-900">BYD HAKA Kendari</p>
            <p class="text-xs text-neutral-400">
                {{ $post->published_at?->translatedFormat('d F Y') }} &middot; {{ $post->views }}x dibaca
            </p>
        </div>
    </div>

    @if($post->featured_image)
        <img src="{{ asset('storage/' . $post->featured_image) }}"
             alt="{{ $post->title }}"
             class="w-full rounded-xl mt-7 md:mt-9 mb-8 md:mb-10 shadow-lg max-h-[240px] md:max-h-[440px] object-cover">
    @endif

    <div class="article-body">
        {!! $post->content !!}
    </div>

    @if($post->tags->isNotEmpty())
        <div class="flex flex-wrap gap-2 mt-10 md:mt-12 pt-7 md:pt-8" style="border-top:1px solid #f0f0f0;">
            @foreach($post->tags as $tag)
                <span class="text-xs font-medium bg-neutral-100 text-neutral-600 px-3 py-1.5 rounded-md">
                    {{ $tag->name }}
                </span>
            @endforeach
        </div>
    @endif

    {{-- CTA di tengah alur baca --}}
    <div class="mt-10 md:mt-12 rounded-2xl p-6 md:p-8 text-center" style="background:#0d0d0f;">
        <h2 class="font-display text-lg md:text-xl font-extrabold tracking-tight mb-2" style="color:#f2f1ec;">
            Tertarik dengan mobil listrik BYD?
        </h2>
        <p class="text-sm leading-relaxed mb-5 max-w-sm mx-auto" style="color:#8d8d93;">
            Tim sales BYD HAKA Kendari siap bantu konsultasi dan jadwal test drive.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya mau tanya soal mobil BYD') }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center text-sm font-semibold px-6 py-3 rounded-full transition-opacity duration-300 hover:opacity-90"
               style="background-color:#e4232b; color:#f2f1ec;">
                Chat WhatsApp
            </a>
            <a href="{{ route('models.index') }}"
               class="inline-flex items-center justify-center text-sm font-semibold px-6 py-3 rounded-full transition-colors duration-300 hover:bg-white/5"
               style="border:1px solid rgba(242,241,236,0.18); color:#f2f1ec;">
                Lihat Model
            </a>
        </div>
    </div>

    @if($related->isNotEmpty())
        <div class="mt-12 md:mt-14 pt-8 md:pt-10" style="border-top:1px solid #f0f0f0;">
            <h2 class="font-display text-lg md:text-xl font-extrabold tracking-tight text-neutral-900 mb-6 md:mb-7">Artikel Terkait</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach($related as $r)
                    <a href="{{ route('blog.show', $r) }}" class="group block">

                        <div class="bg-neutral-100 rounded-xl overflow-hidden mb-3 h-[170px] sm:h-[150px]">
                            @if($r->featured_image)
                                <img src="{{ asset('storage/' . $r->featured_image) }}"
                                     alt="{{ $r->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @endif
                        </div>

                        @if($r->category)
                            <span class="inline-block text-[11px] font-bold uppercase tracking-[0.15em] px-2.5 py-1 rounded mb-2"
                                  style="background-color:#fef2f2; color:#e4232b;">
                                {{ $r->category->name }}
                            </span>
                        @endif

                        <h3 class="font-display font-extrabold tracking-tight text-neutral-900 leading-snug group-hover:opacity-60 transition-opacity">
                            {{ $r->title }}
                        </h3>

                        <p class="text-xs text-neutral-400 mt-2">
                            {{ $r->published_at?->translatedFormat('d F Y') }}
                        </p>

                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-10 md:mt-12 pt-6 md:pt-7" style="border-top:1px solid #f0f0f0;">
        <a href="{{ route('blog.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-neutral-500 hover:text-red-600 transition">
            &larr; Kembali ke Blog
        </a>
    </div>

</article>

@push('schema')
@php
    $schemaArticle = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post->title,
        'description' => $post->seo_description,
        'datePublished' => $post->published_at?->toAtomString(),
        'dateModified' => $post->updated_at->toAtomString(),
        'author' => [
            '@type' => 'Organization',
            'name' => 'BYD HAKA Kendari',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'BYD HAKA Kendari',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/hero-1.jpg'),
            ],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => url()->current(),
        ],
    ];

    if ($post->featured_image) {
        $schemaArticle['image'] = asset('storage/' . $post->featured_image);
    }
@endphp
<script type="application/ld+json">{!! json_encode($schemaArticle, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@endsection