@extends('layouts.app')

@section('title', 'BYD HAKA Kendari — Dealer Resmi Mobil Listrik Sulawesi Tenggara')
@section('meta_description', 'Dealer resmi BYD di Kendari. Cek model, harga, dan promo terbaru mobil listrik BYD untuk warga Sulawesi Tenggara.')

@section('content')

{{-- ===== HERO SLIDER (DARK) ===== --}}
<section class="relative overflow-hidden" style="background:#0d0d0f;">
    <div id="hero-slider" class="relative min-h-[520px] md:min-h-[560px]">

        {{-- SLIDES --}}
        <div class="hero-slide absolute inset-0 transition-opacity duration-1000" style="opacity:1; background-image:url('{{ asset('images/hero-1.jpg') }}'); background-size:cover; background-position:75% center;"></div>
        <div class="hero-slide absolute inset-0 transition-opacity duration-1000" style="opacity:0; background-image:url('{{ asset('images/hero-2.jpeg') }}'); background-size:cover; background-position:75% center;"></div>
        <div class="hero-slide absolute inset-0 transition-opacity duration-1000" style="opacity:0; background-image:url('{{ asset('images/hero-3.jpg') }}'); background-size:cover; background-position:75% center;"></div>

        {{-- Overlay desktop: dari kiri --}}
        <div class="absolute inset-0 hidden md:block" style="background:linear-gradient(90deg,rgba(13,13,15,0.94) 0%,rgba(13,13,15,0.80) 40%,rgba(13,13,15,0.45) 100%);"></div>

        {{-- Overlay mobile: dari bawah, atas dibiarkan terang biar mobil kelihatan --}}
        <div class="absolute inset-0 md:hidden" style="background:linear-gradient(180deg,rgba(13,13,15,0.42) 0%,rgba(13,13,15,0.72) 45%,rgba(13,13,15,0.94) 100%);"></div>

        {{-- Konten --}}
        <div class="relative max-w-6xl mx-auto px-5 md:px-6 flex flex-col justify-end md:justify-center min-h-[520px] md:min-h-[560px] pb-12 md:pb-0 pt-24 md:pt-0">

            <div class="inline-flex items-center gap-2 mb-5 md:mb-6 text-[11px] md:text-xs font-medium tracking-widest uppercase" style="color:#f2f1ec;">
                <span style="width:7px;height:7px;background:#e4232b;border-radius:50%;display:inline-block;flex-shrink:0;"></span>
                Dealer Resmi — Sulawesi Tenggara
            </div>

            <h1 class="font-display text-[2.1rem] leading-[1.08] md:text-6xl md:leading-none font-extrabold tracking-tight mb-5 md:mb-6" style="color:#f2f1ec; max-width:640px; text-shadow:0 2px 24px rgba(0,0,0,0.6);">
                Era mobil listrik dimulai dari <span style="color:#ff3b42;">Kendari.</span>
            </h1>

            <p class="text-base md:text-lg leading-relaxed max-w-xl mb-8 md:mb-10" style="color:#e8e8ec;">
                Lineup lengkap BYD, harga transparan, dan layanan purna jual yang siap di kota Anda. Rasakan berkendara tanpa emisi, tanpa suara mesin.
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('models.index') }}"
                   class="inline-flex items-center justify-center font-semibold text-sm px-6 md:px-8 py-3.5 md:py-4 rounded-full transition-opacity duration-300 hover:opacity-90"
                   style="background:#e4232b;color:#f2f1ec;">
                    Lihat Semua Model
                </a>
                <a href="{{ route('pricelist') }}"
                   class="inline-flex items-center justify-center font-semibold text-sm px-6 md:px-8 py-3.5 md:py-4 rounded-full transition-all duration-300 hover:bg-white/5"
                   style="border:1px solid rgba(242,241,236,0.18);color:#f2f1ec;">
                    Lihat Harga
                </a>
            </div>
        </div>
    </div>

    {{-- HUD strip --}}
    <div style="border-top:1px solid rgba(242,241,236,0.08);">
        <div class="max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-4">
            <div class="px-5 md:px-6 py-5 md:py-7 md:border-r" style="border-color:rgba(242,241,236,0.08);">
                <div class="text-[10px] md:text-[11px] uppercase tracking-[0.15em] md:tracking-[0.18em] mb-2" style="color:#8d8d93;">Jarak Tempuh</div>
                <div class="font-display text-xl md:text-2xl font-extrabold tracking-tight" style="color:#f2f1ec;">530 <span class="text-sm font-normal" style="color:#8d8d93;">km</span></div>
            </div>
            <div class="px-5 md:px-6 py-5 md:py-7 md:border-r border-l md:border-l-0" style="border-color:rgba(242,241,236,0.08);">
                <div class="text-[10px] md:text-[11px] uppercase tracking-[0.15em] md:tracking-[0.18em] mb-2" style="color:#8d8d93;">0–100 km/h</div>
                <div class="font-display text-xl md:text-2xl font-extrabold tracking-tight" style="color:#f2f1ec;">8.6 <span class="text-sm font-normal" style="color:#8d8d93;">detik</span></div>
            </div>
            <div class="px-5 md:px-6 py-5 md:py-7 md:border-r border-t md:border-t-0" style="border-color:rgba(242,241,236,0.08);">
                <div class="text-[10px] md:text-[11px] uppercase tracking-[0.15em] md:tracking-[0.18em] mb-2" style="color:#8d8d93;">Fast Charging</div>
                <div class="font-display text-xl md:text-2xl font-extrabold tracking-tight" style="color:#f2f1ec;">30 <span class="text-sm font-normal" style="color:#8d8d93;">menit</span></div>
            </div>
            <div class="px-5 md:px-6 py-5 md:py-7 border-t md:border-t-0 border-l md:border-l-0" style="border-color:rgba(242,241,236,0.08);">
                <div class="text-[10px] md:text-[11px] uppercase tracking-[0.15em] md:tracking-[0.18em] mb-2" style="color:#8d8d93;">Garansi Baterai</div>
                <div class="font-display text-xl md:text-2xl font-extrabold tracking-tight" style="color:#f2f1ec;">8 <span class="text-sm font-normal" style="color:#8d8d93;">tahun</span></div>
            </div>
        </div>
    </div>
</section>

{{-- ===== LINEUP MOBIL ===== --}}
<section id="lineup" class="bg-white py-14 md:py-20 reveal">
    <div class="max-w-6xl mx-auto px-5 md:px-6">

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 md:gap-5 mb-9 md:mb-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em]" style="color:#e4232b;">Lineup</span>
                <h2 class="font-display text-2xl md:text-5xl font-extrabold tracking-tight text-neutral-900 mt-3 leading-tight">
                    Pilih kendaraan Anda.
                </h2>
            </div>

            @if($models->count())
                <a href="{{ route('models.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-neutral-900 hover:opacity-50 transition-opacity shrink-0">
                    Lihat semua model
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @endif
        </div>

        @if($models->isEmpty())

            <div class="text-center py-16 rounded-2xl border border-neutral-200 bg-neutral-50">
                <svg class="w-14 h-14 mx-auto mb-4 text-neutral-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 17l2 2 6-6M3 12l2-6h14l2 6M5 12v6h14v-6M5 12h14"/>
                </svg>
                <p class="text-neutral-500">Data model mobil belum tersedia.</p>
            </div>

        @else

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                @foreach($models as $model)
                    <a href="{{ route('models.show', $model) }}"
                       class="group block bg-white rounded-2xl overflow-hidden border border-neutral-200 transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.15)]">

                        <div class="bg-neutral-50 overflow-hidden relative h-[220px] md:h-[270px]">
                            <span class="absolute top-4 left-4 z-10 text-[10px] font-bold uppercase tracking-[0.15em] px-3 py-1.5 rounded-full"
                                  style="background-color:{{ $model->type_color }}; color:#f2f1ec;">
                                {{ $model->type_label }}
                            </span>
                            @if($model->thumbnail)
                                <img src="{{ asset('storage/' . $model->thumbnail) }}"
                                     alt="{{ $model->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                                <div class="flex items-center justify-center h-full text-neutral-300">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 17l2 2 6-6M3 12l2-6h14l2 6M5 12v6h14v-6M5 12h14"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 md:p-7">

                            <h3 class="font-display text-xl md:text-2xl font-extrabold tracking-tight text-neutral-900 mb-2">
                                {{ $model->name }}
                            </h3>

                            @if($model->short_description)
                                <p class="text-neutral-500 text-sm leading-relaxed line-clamp-2">
                                    {{ $model->short_description }}
                                </p>
                            @endif

                            @if($model->range_km || $model->acceleration)
                                <div class="flex gap-8 md:gap-10 mt-5 md:mt-6 pt-5 md:pt-6" style="border-top:1px solid #f0f0f0;">
                                    @if($model->range_km)
                                        <div>
                                            <div class="text-[10px] uppercase tracking-[0.15em] text-neutral-400 mb-1.5">Jarak Tempuh</div>
                                            <div class="font-display font-extrabold tracking-tight text-neutral-900">{{ $model->range_km }}</div>
                                        </div>
                                    @endif
                                    @if($model->acceleration)
                                        <div>
                                            <div class="text-[10px] uppercase tracking-[0.15em] text-neutral-400 mb-1.5">0–100 km/h</div>
                                            <div class="font-display font-extrabold tracking-tight text-neutral-900">{{ $model->acceleration }}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="flex items-center justify-between mt-5 md:mt-6 pt-5 md:pt-6" style="border-top:1px solid #f0f0f0;">
                                <div>
                                    <div class="text-[10px] uppercase tracking-[0.15em] text-neutral-400 mb-1">Mulai dari</div>
                                    <div class="font-display text-lg font-extrabold tracking-tight" style="color:#e4232b;">
                                        {{ $model->formatted_starting_price ?? 'Segera hadir' }}
                                    </div>
                                </div>

                                <span class="w-10 h-10 shrink-0 rounded-full flex items-center justify-center transition-colors duration-300 bg-neutral-100 group-hover:bg-[#e4232b]">
                                    <svg class="w-4 h-4 text-neutral-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>

                        </div>
                    </a>
                @endforeach
            </div>

        @endif

    </div>
</section>
{{-- ===== KENALAN SAMA SALES ===== --}}
<section class="bg-white py-14 md:py-20 reveal" style="border-top:1px solid #f0f0f0;">
    <div class="max-w-6xl mx-auto px-5 md:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">

            {{-- Foto --}}
            <div class="order-1">
                <div class="relative rounded-2xl overflow-hidden bg-neutral-100 max-w-md mx-auto lg:mx-0"
                     style="box-shadow:0 30px 70px -25px rgba(0,0,0,0.35);">
                    <img src="{{ asset('images/sales.jpeg') }}"
                         alt="Umy Kalsum — Sales Supervisor BYD HAKA Kendari"
                         loading="lazy"
                         class="w-full h-full object-cover"
                         style="aspect-ratio:4/5;">
                    <span class="absolute top-4 left-4 text-[10px] font-bold uppercase tracking-[0.15em] px-3 py-1.5 rounded-full backdrop-blur-sm"
                          style="background-color:rgba(228,35,43,0.92); color:#f2f1ec;">
                        Sales Supervisor
                    </span>
                </div>
            </div>

            {{-- Teks --}}
            <div class="order-2 text-center lg:text-left">
                <span class="text-xs font-bold uppercase tracking-[0.2em]" style="color:#e4232b;">Konsultan Anda</span>

                <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight text-neutral-900 mt-3 mb-2">
                    Umy Kalsum
                </h2>

                <p class="text-sm font-semibold text-neutral-400 uppercase tracking-[0.1em] mb-6">
                    Sales Supervisor — BYD HAKA Kendari
                </p>

                <p class="text-base md:text-lg text-neutral-600 leading-relaxed mb-8 max-w-md mx-auto lg:mx-0">
                    Halo, saya Umy Kalsum. Saya siap membantu Anda menemukan mobil listrik BYD yang paling pas — mulai dari pilih model, simulasi kredit, sampai jadwal test drive. Konsultasi gratis, tanpa keharusan membeli.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="https://wa.me/6285241670847?text={{ urlencode('Halo Bu Umy, saya mau konsultasi soal mobil listrik BYD') }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center font-semibold px-7 py-3.5 rounded-full transition-opacity duration-300 hover:opacity-90"
                       style="background-color:#e4232b; color:#f2f1ec;">
                        <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Konsultasi via WhatsApp
                    </a>

                    <a href="{{ route('kontak') }}"
                       class="inline-flex items-center justify-center font-semibold px-7 py-3.5 rounded-full transition-colors duration-300 hover:bg-neutral-50"
                       style="border:1px solid #e5e5e5; color:#0d0d0f;">
                        Isi Form Kontak
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== LOKASI + PETA ===== --}}
<section class="bg-neutral-50 py-14 md:py-20 reveal" style="border-top:1px solid #f0f0f0;">
    <div class="max-w-6xl mx-auto px-5 md:px-6">

        <div class="mb-8 md:mb-10">
            <span class="text-xs font-bold uppercase tracking-[0.2em]" style="color:#e4232b;">Lokasi</span>
            <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight text-neutral-900 mt-3">
                Kunjungi Showroom Kami
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">

            {{-- Peta --}}
            <div class="lg:col-span-2 rounded-2xl overflow-hidden border border-neutral-200 relative h-[300px] md:h-auto md:min-h-[420px]">
                <a href="https://maps.app.goo.gl/qc1LAak8oqgAsA3L7"
                   target="_blank" rel="noopener"
                   class="absolute top-4 left-4 z-10 inline-flex items-center gap-2 text-sm font-semibold px-4 py-2.5 rounded-lg shadow-md transition-opacity hover:opacity-90"
                   style="background-color:#ffffff; color:#0d0d0f;">
                    Buka di Maps
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

                <iframe
                    src="https://www.google.com/maps?q=BYD+HAKA+Kendari,+Anduonohu,+Poasia,+Kendari&hl=id&z=17&output=embed"
                    width="100%"
                    height="100%"
                    style="border:0; display:block; height:100%;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi BYD HAKA Kendari">
                </iframe>
            </div>

            {{-- Info kontak --}}
            <div class="bg-white rounded-2xl p-6 md:p-8 border border-neutral-200 flex flex-col">

                <div class="mb-6 md:mb-7">
                    <div class="text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-400 mb-2">Alamat</div>
                    <p class="text-neutral-900 leading-relaxed font-medium">
                        BYD HAKA Kendari<br>
                        Anduonohu, Poasia<br>
                        Kota Kendari, Sulawesi Tenggara 93231
                    </p>
                </div>

                <div class="mb-6 md:mb-7 pt-6 md:pt-7" style="border-top:1px solid #f0f0f0;">
                    <div class="text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-400 mb-2">Jam Operasional</div>
                    <p class="text-neutral-900 leading-relaxed font-medium">
                        Senin – Sabtu<br>
                        08.00 – 17.00 WITA
                    </p>
                </div>

                <div class="mb-7 md:mb-8 pt-6 md:pt-7" style="border-top:1px solid #f0f0f0;">
                    <div class="text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-400 mb-2">Telepon</div>
                    <a href="tel:+6285241670847" class="text-neutral-900 font-medium hover:opacity-60 transition-opacity">
                        0852-4167-0847
                    </a>
                </div>

                <div class="mt-auto flex flex-col gap-3">
                    <a href="https://wa.me/6285241670847?text={{ urlencode('Halo BYD HAKA Kendari, saya mau tanya soal mobil BYD') }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center font-semibold px-6 py-3.5 rounded-full transition-opacity duration-300 hover:opacity-90"
                       style="background-color:#e4232b; color:#f2f1ec;">
                        Chat WhatsApp
                    </a>

                    <a href="{{ route('kontak') }}"
                       class="inline-flex items-center justify-center font-semibold px-6 py-3.5 rounded-full transition-colors duration-300 hover:bg-neutral-50"
                       style="border:1px solid #e5e5e5; color:#0d0d0f;">
                        Jadwalkan Test Drive
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>

{{-- ===== BLOG TERBARU ===== --}}
@if($latestPosts->isNotEmpty())
<section class="bg-white py-14 md:py-20 reveal">
    <div class="max-w-6xl mx-auto px-5 md:px-6">

        <div class="flex items-end justify-between mb-8 md:mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em]" style="color:#e4232b;">Jurnal</span>
                <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight text-neutral-900 mt-3">
                    Artikel Terbaru
                </h2>
            </div>
            <a href="{{ route('blog.index') }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-semibold text-neutral-900 hover:opacity-50 transition-opacity">
                Lihat semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
            @foreach($latestPosts as $post)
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
                    <h3 class="font-display text-lg font-extrabold tracking-tight text-neutral-900 leading-snug group-hover:opacity-60 transition-opacity">
                        {{ $post->title }}
                    </h3>
                </a>
            @endforeach
        </div>

        <div class="mt-8 sm:hidden">
            <a href="{{ route('blog.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-neutral-900">
                Lihat semua artikel
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

    </div>
</section>
@endif

@push('schema')
@php
    $schemaWebsite = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'BYD HAKA Kendari',
        'url' => url('/'),
        'inLanguage' => 'id-ID',
        'publisher' => [
            '@type' => 'AutoDealer',
            'name' => 'BYD HAKA Kendari',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schemaWebsite, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@push('scripts')
<script>
(function(){
    var slides = document.querySelectorAll('#hero-slider .hero-slide');
    if (slides.length < 2) return;

    var current = 0;
    setInterval(function(){
        slides[current].style.opacity = '0';
        current = (current + 1) % slides.length;
        slides[current].style.opacity = '1';
    }, 4000);
})();
</script>
@endpush

@endsection