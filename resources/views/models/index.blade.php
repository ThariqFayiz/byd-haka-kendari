@extends('layouts.app')

@section('title', 'Lineup Mobil Listrik BYD di Kendari')
@section('meta_description', 'Pilih mobil listrik BYD favoritmu di Kendari. Cek spesifikasi, jarak tempuh, dan harga terbaru semua model BYD resmi.')

@php
    $waNumber = '6285241670847';
@endphp

@section('content')

{{-- HERO DARK --}}
<section class="relative overflow-hidden" style="background: radial-gradient(ellipse at 30% 40%, #1c1c22 0%, #0d0d0f 70%);">

    {{-- Foto latar tipis --}}
    @if($models->first()?->thumbnail)
        <div class="absolute inset-0"
             style="background-image:url('{{ asset('storage/' . $models->first()->thumbnail) }}');
                    background-size:cover; background-position:center; opacity:0.38;"></div>
        <div class="absolute inset-0" style="background:linear-gradient(180deg, rgba(13,13,15,0.55) 0%, rgba(13,13,15,0.78) 100%);"></div>
    @endif

    <div class="relative max-w-6xl mx-auto px-5 md:px-6 py-12 md:py-20 text-center">

        <span class="inline-flex items-center gap-2 text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] md:tracking-[0.2em] px-3.5 md:px-4 py-2 rounded-full mb-5 md:mb-6"
              style="background-color:rgba(242,241,236,0.08); color:#f2f1ec; border:1px solid rgba(242,241,236,0.18);">
            <span class="w-1.5 h-1.5 rounded-full" style="background-color:#e4232b;"></span>
            Lineup 2026
        </span>

        <h1 class="font-display text-3xl md:text-6xl font-extrabold tracking-tight leading-tight mb-4 md:mb-5" style="color:#f2f1ec;">
            Pilih mobil listrik <br class="hidden md:block">
            <span style="color:#ff3b42;">BYD</span> kamu.
        </h1>

        <p class="text-base md:text-lg max-w-2xl mx-auto leading-relaxed mb-8 md:mb-10" style="color:#e8e8ec;">
            Dari city car lincah sampai MPV keluarga — semua model BYD resmi tersedia di Kendari.
        </p>

        {{-- Strip angka --}}
        <div class="grid grid-cols-3 gap-3 md:flex md:flex-wrap md:items-center md:justify-center md:gap-x-12 md:gap-y-6 pt-7 md:pt-8 max-w-2xl mx-auto"
             style="border-top:1px solid rgba(242,241,236,0.08);">
            <div>
                <div class="font-display text-2xl md:text-3xl font-extrabold tracking-tight" style="color:#f2f1ec;">{{ $models->count() }}</div>
                <div class="text-[10px] md:text-[11px] uppercase tracking-[0.14em] md:tracking-[0.18em] mt-1 leading-tight" style="color:#8d8d93;">Model Tersedia</div>
            </div>
            <div>
                <div class="font-display text-2xl md:text-3xl font-extrabold tracking-tight" style="color:#f2f1ec;">{{ $models->sum(fn($m) => $m->variants->count()) }}</div>
                <div class="text-[10px] md:text-[11px] uppercase tracking-[0.14em] md:tracking-[0.18em] mt-1 leading-tight" style="color:#8d8d93;">Pilihan Varian</div>
            </div>
            <div>
                <div class="font-display text-2xl md:text-3xl font-extrabold tracking-tight" style="color:#f2f1ec;">8</div>
                <div class="text-[10px] md:text-[11px] uppercase tracking-[0.14em] md:tracking-[0.18em] mt-1 leading-tight" style="color:#8d8d93;">Tahun Garansi</div>
            </div>
        </div>

    </div>
</section>

{{-- LINEUP GRID (terang) --}}
<section class="bg-neutral-50 py-14 md:py-24">
    <div class="max-w-6xl mx-auto px-5 md:px-6">

        @if($models->isEmpty())

            <div class="text-center py-16 md:py-20 bg-white rounded-2xl border border-neutral-200">
                <svg class="w-16 h-16 mx-auto mb-5 text-neutral-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 17l2 2 6-6M3 12l2-6h14l2 6M5 12v6h14v-6M5 12h14"/>
                </svg>
                <h2 class="font-display text-xl md:text-2xl font-extrabold tracking-tight text-neutral-900 mb-2">Belum ada model tersedia</h2>
                <p class="text-neutral-500 px-6">Data model mobil belum ditambahkan. Silakan cek kembali nanti.</p>
            </div>

        @else

            <div class="mb-9 md:mb-12 text-center">
                <span class="text-xs md:text-sm font-bold uppercase tracking-[0.2em]" style="color:#e4232b;">Katalog Mobil</span>
                <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight text-neutral-900 mt-3">
                    {{ $models->count() }} Model Tersedia
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">

                @foreach($models as $model)
                    <a href="{{ route('models.show', $model) }}"
                       class="group block bg-white rounded-2xl overflow-hidden border border-neutral-200 transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.15)]">

                        {{-- Thumbnail --}}
                        <div class="bg-neutral-50 overflow-hidden relative h-[220px] md:h-[240px]">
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

                        {{-- Konten --}}
                        <div class="p-5 md:p-7">

                            <h3 class="font-display text-xl md:text-2xl font-extrabold tracking-tight text-neutral-900 mb-2">
                                {{ $model->name }}
                            </h3>

                            @if($model->short_description)
                                <p class="text-neutral-500 text-sm leading-relaxed line-clamp-2">
                                    {{ $model->short_description }}
                                </p>
                            @endif

                            {{-- Spec list --}}
                            @if($model->range_km || $model->acceleration || $model->battery_capacity || $model->charging_time)
                                <div class="mt-5 md:mt-6 pt-5 md:pt-6 space-y-3" style="border-top:1px solid #f0f0f0;">

                                    @if($model->range_km)
                                        <div class="flex items-baseline justify-between gap-3" style="min-height:24px;">
                                            <span class="text-xs uppercase tracking-[0.12em] text-neutral-400 shrink-0">Jarak Tempuh</span>
                                            <span class="font-display font-extrabold tracking-tight text-neutral-900 text-right">{{ $model->range_km }}</span>
                                        </div>
                                    @endif

                                    @if($model->acceleration)
                                        <div class="flex items-baseline justify-between gap-3" style="min-height:24px;">
                                            <span class="text-xs uppercase tracking-[0.12em] text-neutral-400 shrink-0">0–100 km/h</span>
                                            <span class="font-display font-extrabold tracking-tight text-neutral-900 text-right">{{ $model->acceleration }}</span>
                                        </div>
                                    @endif

                                    @if($model->battery_capacity)
                                        <div class="flex items-baseline justify-between gap-3" style="min-height:24px;">
                                            <span class="text-xs uppercase tracking-[0.12em] text-neutral-400 shrink-0">Baterai</span>
                                            <span class="font-display font-extrabold tracking-tight text-neutral-900 text-right">{{ $model->battery_capacity }}</span>
                                        </div>
                                    @endif

                                    @if($model->charging_time)
                                        <div class="flex items-baseline justify-between gap-3" style="min-height:24px;">
                                            <span class="text-xs uppercase tracking-[0.12em] text-neutral-400 shrink-0">Fast Charging</span>
                                            <span class="font-display font-extrabold tracking-tight text-neutral-900 text-right">{{ $model->charging_time }}</span>
                                        </div>
                                    @endif

                                </div>
                            @endif

                            {{-- Harga + CTA --}}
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

{{-- CTA BAWAH (dark) --}}
<section class="py-14 md:py-20" style="background: radial-gradient(ellipse at 50% 50%, #1c1c22 0%, #0d0d0f 75%);">
    <div class="max-w-3xl mx-auto px-5 md:px-6 text-center">

        <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight mb-4" style="color:#f2f1ec;">
            Mau test drive langsung?
        </h2>

        <p class="text-base md:text-lg mb-8 max-w-xl mx-auto leading-relaxed" style="color:#8d8d93;">
            Datang ke showroom BYD HAKA Kendari, atau hubungi tim sales kami dulu untuk konsultasi dan simulasi kredit.
        </p>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya mau jadwalkan test drive') }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 rounded-full transition-opacity duration-300 hover:opacity-90"
               style="background-color:#e4232b; color:#f2f1ec;">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Hubungi via WhatsApp
            </a>

            <a href="{{ route('pricelist') }}"
               class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 rounded-full transition-all duration-300 hover:bg-white/5"
               style="border:1px solid rgba(242,241,236,0.18); color:#f2f1ec;">
                Lihat Pricelist
            </a>
        </div>

    </div>
</section>

@endsection