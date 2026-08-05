@extends('layouts.app')

@section('title', $model->seo_title ?? $model->name . ' — BYD HAKA Kendari')
@section('meta_description', $model->seo_description ?? $model->short_description)
@section('og_type', 'product')
@section('og_image', $model->thumbnail ? asset('storage/' . $model->thumbnail) : asset('images/hero-1.jpg'))

@php
    $waNumber = '6285241670847';
@endphp

@section('content')

{{-- HERO DARK --}}
<section class="relative overflow-hidden" style="background: radial-gradient(ellipse at 30% 40%, #1c1c22 0%, #0d0d0f 70%);">

    {{-- Glow merah di belakang mobil --}}
    <div class="absolute pointer-events-none hidden lg:block"
         style="top:50%; right:6%; width:700px; height:700px; transform:translateY(-50%);
                background:radial-gradient(circle, rgba(228,35,43,0.20), transparent 65%);
                filter:blur(40px); z-index:0;"></div>

    <div class="relative max-w-6xl mx-auto px-5 md:px-6 py-10 md:py-20" style="z-index:1;">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs md:text-sm mb-8 md:mb-12" style="color:#8d8d93;">
            <a href="{{ url('/') }}" class="hover:opacity-60 transition-opacity">Home</a>
            <span style="color:#3a3a42;">/</span>
            <a href="{{ route('models.index') }}" class="hover:opacity-60 transition-opacity">Model</a>
            <span style="color:#3a3a42;">/</span>
            <span class="truncate" style="color:#f2f1ec;">{{ $model->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-9 lg:gap-20 items-center">

            {{-- Foto: tampil duluan di mobile --}}
            <div class="order-1 lg:order-2">
                @if($model->thumbnail)
                    <div class="rounded-2xl overflow-hidden"
                         style="box-shadow:0 40px 80px -20px rgba(0,0,0,0.75); border:1px solid rgba(242,241,236,0.08);">
                        <img src="{{ asset('storage/' . $model->thumbnail) }}"
                             alt="{{ $model->name }}"
                             class="w-full object-cover max-h-[260px] md:max-h-[480px]">
                    </div>
                @else
                    <div class="rounded-2xl flex items-center justify-center h-[220px] md:h-[380px]" style="background:#1c1c22;">
                        <svg class="w-20 h-20 md:w-24 md:h-24" style="color:#3a3a42;" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 17l2 2 6-6M3 12l2-6h14l2 6M5 12v6h14v-6M5 12h14"/>
                        </svg>
                    </div>
                @endif
            </div>

            {{-- Teks --}}
            <div class="order-2 lg:order-1">
                <span class="inline-flex items-center gap-2 text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] md:tracking-[0.2em] px-3.5 md:px-4 py-2 rounded-full mb-5 md:mb-7"
                      style="background-color:rgba(242,241,236,0.08); color:#f2f1ec; border:1px solid rgba(242,241,236,0.18);">
                    <span class="w-1.5 h-1.5 rounded-full" style="background-color:#e4232b;"></span>
                    {{ $model->type_label }}
                </span>

                <h1 class="font-display text-4xl md:text-7xl font-extrabold tracking-tight leading-[0.95] mb-4 md:mb-6" style="color:#f2f1ec;">
                    {{ $model->name }}
                </h1>

                @if($model->short_description)
                    <p class="text-base md:text-lg leading-relaxed mb-8 md:mb-10 max-w-md" style="color:#8d8d93;">
                        {{ $model->short_description }}
                    </p>
                @endif

                @if($model->starting_price)
                    <div class="mb-8 md:mb-10 pb-8 md:pb-10" style="border-bottom:1px solid rgba(242,241,236,0.08);">
                        <span class="block rounded mb-3 md:mb-4" style="width:48px; height:4px; background:#e4232b;"></span>
                        <div class="text-[11px] uppercase tracking-[0.18em] mb-2 md:mb-3" style="color:#8d8d93;">Harga mulai dari</div>
                        <div class="font-display text-3xl md:text-5xl font-extrabold tracking-tight" style="color:#f2f1ec;">
                            {{ $model->formatted_starting_price }}
                        </div>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-3">
                    @if($model->variants->count())
                        <a href="#varian"
                           class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 md:py-4 rounded-full transition-opacity duration-300 hover:opacity-90"
                           style="background-color:#e4232b; color:#f2f1ec;">
                            Lihat harga &amp; varian
                        </a>
                    @endif
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya mau jadwalkan test drive ' . $model->name) }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 md:py-4 rounded-full transition-all duration-300 hover:bg-white/5"
                       style="border:1px solid rgba(242,241,236,0.18); color:#f2f1ec;">
                        Jadwalkan test drive
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- SPEC STRIP --}}
@if($model->range_km || $model->acceleration || $model->battery_capacity || $model->charging_time)
<section style="background:#0d0d0f; border-top:1px solid rgba(242,241,236,0.06);">
    <div class="max-w-6xl mx-auto px-5 md:px-6 py-10 md:py-14">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-y-8 md:gap-y-10 gap-x-5 md:gap-x-6">

            @if($model->range_km)
                <div class="lg:px-7 lg:border-l" style="border-color:rgba(242,241,236,0.08);">
                    <div class="lg:pl-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6 mb-3 md:mb-4" fill="none" stroke="#e4232b" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        <div class="text-[10px] md:text-[11px] uppercase tracking-[0.15em] md:tracking-[0.18em] mb-2" style="color:#8d8d93;">Jarak Tempuh</div>
                        <div class="font-display text-xl md:text-3xl font-extrabold tracking-tight" style="color:#f2f1ec;">
                            {{ $model->range_km }}
                        </div>
                    </div>
                </div>
            @endif

            @if($model->acceleration)
                <div class="lg:px-7 lg:border-l" style="border-color:rgba(242,241,236,0.08);">
                    <div class="lg:pl-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6 mb-3 md:mb-4" fill="none" stroke="#e4232b" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-[10px] md:text-[11px] uppercase tracking-[0.15em] md:tracking-[0.18em] mb-2" style="color:#8d8d93;">0–100 km/h</div>
                        <div class="font-display text-xl md:text-3xl font-extrabold tracking-tight" style="color:#f2f1ec;">
                            {{ $model->acceleration }}
                        </div>
                    </div>
                </div>
            @endif

            @if($model->battery_capacity)
                <div class="lg:px-7 lg:border-l" style="border-color:rgba(242,241,236,0.08);">
                    <div class="lg:pl-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6 mb-3 md:mb-4" fill="none" stroke="#e4232b" stroke-width="1.6" viewBox="0 0 24 24">
                            <rect x="2" y="7" width="16" height="10" rx="2"/>
                            <path stroke-linecap="round" d="M22 11v2"/>
                            <path stroke-linecap="round" d="M6 10v4M10 10v4"/>
                        </svg>
                        <div class="text-[10px] md:text-[11px] uppercase tracking-[0.15em] md:tracking-[0.18em] mb-2" style="color:#8d8d93;">Kapasitas Baterai</div>
                        <div class="font-display text-xl md:text-3xl font-extrabold tracking-tight" style="color:#f2f1ec;">
                            {{ $model->battery_capacity }}
                        </div>
                    </div>
                </div>
            @endif

            @if($model->charging_time)
                <div class="lg:px-7 lg:border-l" style="border-color:rgba(242,241,236,0.08);">
                    <div class="lg:pl-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6 mb-3 md:mb-4" fill="none" stroke="#e4232b" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <div class="text-[10px] md:text-[11px] uppercase tracking-[0.15em] md:tracking-[0.18em] mb-2" style="color:#8d8d93;">Fast Charging</div>
                        <div class="font-display text-xl md:text-3xl font-extrabold tracking-tight" style="color:#f2f1ec;">
                            {{ $model->charging_time }}
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</section>
@endif

{{-- DESKRIPSI (terang) --}}
@if($model->description)
<section class="bg-white py-14 md:py-28">
    <div class="max-w-3xl mx-auto px-5 md:px-6">

        <div class="mb-8 md:mb-10">
            <span class="text-xs font-bold uppercase tracking-[0.2em]" style="color:#e4232b;">Tentang</span>
            <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight text-neutral-900 mt-3">
                Kenapa pilih {{ $model->name }}?
            </h2>
        </div>

        <div class="article-body">
            {!! $model->description !!}
        </div>

    </div>
</section>
@endif

{{-- VARIAN & HARGA --}}
@if($model->variants->count())
<section id="varian" class="bg-neutral-50 py-14 md:py-28" style="border-top:1px solid #f0f0f0;">
    <div class="max-w-5xl mx-auto px-5 md:px-6">

        <div class="text-center mb-9 md:mb-14">
            <span class="text-xs font-bold uppercase tracking-[0.2em]" style="color:#e4232b;">Harga</span>
            <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight text-neutral-900 mt-3">
                Varian {{ $model->name }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6 items-stretch">
            @foreach($model->variants as $variant)

                <div class="flex flex-col h-full bg-white rounded-2xl p-6 md:p-8 border border-neutral-200 transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.15)]">

                    <h3 class="font-display text-lg md:text-xl font-extrabold tracking-tight text-neutral-900 mb-2">
                        {{ $variant->name }}
                    </h3>

                    <div class="font-display text-xl md:text-2xl font-extrabold tracking-tight mb-6 md:mb-7" style="color:#e4232b;">
                        {{ $variant->formatted_price }}
                    </div>

                    @if(is_array($variant->specs) && count($variant->specs))
                        <div class="pt-5 md:pt-6 space-y-3 md:space-y-3.5 flex-1" style="border-top:1px solid #f0f0f0;">
                            @foreach($variant->specs as $key => $value)
                                <div class="flex items-baseline justify-between gap-3 text-sm">
                                    <span class="text-neutral-400 shrink-0">{{ is_numeric($key) ? '' : $key }}</span>
                                    <span class="font-semibold text-neutral-900 text-right">
                                        {{ is_array($value) ? implode(', ', $value) : $value }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya tertarik dengan ' . $model->name . ' varian ' . $variant->name . '. Bisa dibantu info lengkapnya?') }}"
                       target="_blank" rel="noopener"
                       class="mt-6 md:mt-7 w-full inline-flex items-center justify-center font-semibold px-6 py-3.5 rounded-full transition-opacity duration-300 hover:opacity-90"
                       style="background-color:#e4232b; color:#f2f1ec;">
                        Konsultasi
                    </a>

                </div>
            @endforeach
        </div>

        <p class="text-center text-sm text-neutral-400 mt-8 md:mt-10">
            *Harga dapat berubah sewaktu-waktu. Hubungi kami untuk harga OTR Kendari terbaru.
        </p>

    </div>
</section>
@endif

{{-- MODEL LAIN --}}
@if($otherModels->count())
<section class="bg-white py-14 md:py-28" style="border-top:1px solid #f0f0f0;">
    <div class="max-w-6xl mx-auto px-5 md:px-6">

        <div class="flex items-end justify-between mb-8 md:mb-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em]" style="color:#e4232b;">Lainnya</span>
                <h2 class="font-display text-xl md:text-3xl font-extrabold tracking-tight text-neutral-900 mt-3">
                    Model BYD lainnya
                </h2>
            </div>
            <a href="{{ route('models.index') }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-semibold text-neutral-900 hover:opacity-50 transition-opacity">
                Lihat semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
            @foreach($otherModels as $other)
                <a href="{{ route('models.show', $other) }}"
                   class="group block bg-white rounded-2xl overflow-hidden border border-neutral-200 transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.15)]">

                    <div class="bg-neutral-50 overflow-hidden relative h-[190px] md:h-[210px]">
                        <span class="absolute top-4 left-4 z-10 text-[10px] font-bold uppercase tracking-[0.15em] px-3 py-1.5 rounded-full"
                              style="background-color:{{ $other->type_color }}; color:#f2f1ec;">
                            {{ $other->type_label }}
                        </span>
                        @if($other->thumbnail)
                            <img src="{{ asset('storage/' . $other->thumbnail) }}"
                                 alt="{{ $other->name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="flex items-center justify-center h-full text-neutral-300">
                                <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 17l2 2 6-6M3 12l2-6h14l2 6M5 12v6h14v-6M5 12h14"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="p-5 md:p-6">
                        <h3 class="font-display text-lg md:text-xl font-extrabold tracking-tight text-neutral-900 mb-1.5">
                            {{ $other->name }}
                        </h3>
                        @if($other->starting_price)
                            <div class="text-sm text-neutral-400">
                                Mulai <span class="font-semibold" style="color:#e4232b;">{{ $other->formatted_starting_price }}</span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-7 sm:hidden">
            <a href="{{ route('models.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-neutral-900">
                Lihat semua model
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

    </div>
</section>
@endif

{{-- CTA BAWAH --}}
<section class="relative overflow-hidden py-14 md:py-24" style="background: radial-gradient(ellipse at 50% 45%, #1c1c22 0%, #0d0d0f 75%);">

    @if($model->thumbnail)
        <div class="absolute inset-0"
             style="background-image:url('{{ asset('storage/' . $model->thumbnail) }}');
                    background-size:cover; background-position:center; opacity:0.22;"></div>
        <div class="absolute inset-0" style="background:linear-gradient(180deg, rgba(13,13,15,0.70) 0%, rgba(13,13,15,0.88) 100%);"></div>
    @endif

    <div class="relative max-w-3xl mx-auto px-5 md:px-6 text-center">

        <h2 class="font-display text-2xl md:text-5xl font-extrabold tracking-tight mb-4 md:mb-5" style="color:#f2f1ec;">
            Tertarik dengan {{ $model->name }}?
        </h2>

        <p class="text-base md:text-lg mb-8 md:mb-10 max-w-lg mx-auto leading-relaxed" style="color:#e8e8ec;">
            Tim sales BYD HAKA Kendari siap bantu konsultasi, simulasi kredit, dan jadwal test drive.
        </p>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya tertarik dengan ' . $model->name) }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 md:py-4 rounded-full transition-opacity duration-300 hover:opacity-90"
               style="background-color:#e4232b; color:#f2f1ec;">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Hubungi via WhatsApp
            </a>

            <a href="{{ route('pricelist') }}"
               class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 md:py-4 rounded-full transition-all duration-300 hover:bg-white/5"
               style="border:1px solid rgba(242,241,236,0.18); color:#f2f1ec;">
                Bandingkan Harga
            </a>
        </div>

    </div>
</section>

@push('schema')
@php
    $schemaProduct = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => 'BYD ' . $model->name,
        'description' => $model->seo_description,
        'brand' => ['@type' => 'Brand', 'name' => 'BYD'],
        'category' => 'Mobil Listrik',
        'url' => url()->current(),
    ];

    if ($model->thumbnail) {
        $schemaProduct['image'] = asset('storage/' . $model->thumbnail);
    }

    if ($model->variants->count()) {
        $schemaProduct['offers'] = [
            '@type' => 'AggregateOffer',
            'priceCurrency' => 'IDR',
            'lowPrice' => (string) (int) $model->variants->min('price'),
            'highPrice' => (string) (int) $model->variants->max('price'),
            'offerCount' => (string) $model->variants->count(),
            'availability' => 'https://schema.org/InStock',
            'seller' => ['@type' => 'AutoDealer', 'name' => 'BYD HAKA Kendari'],
        ];
    }

    $schemaBreadcrumb = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Model', 'item' => route('models.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $model->name, 'item' => url()->current()],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schemaProduct, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($schemaBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@endsection