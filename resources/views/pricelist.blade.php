@extends('layouts.app')

@section('title', 'Pricelist BYD HAKA Kendari — Harga Semua Model & Varian')
@section('meta_description', 'Daftar harga OTR lengkap semua model dan varian mobil BYD di Kendari: Atto 1, M6, Atto 3, Sealion 7, Seal, Dolphin, hingga Denza D9. Update terbaru.')

@php
    $waNumber = '6285241670847';
    $totalVarian = $models->sum(fn ($m) => $m->variants->count());
@endphp

@section('content')

{{-- HERO DARK --}}
<section class="relative overflow-hidden" style="background: radial-gradient(ellipse at 30% 40%, #1c1c22 0%, #0d0d0f 70%);">
    <div class="relative max-w-6xl mx-auto px-5 md:px-6 py-12 md:py-16 text-center">

        <span class="inline-flex items-center gap-2 text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] md:tracking-[0.2em] px-3.5 md:px-4 py-2 rounded-full mb-5 md:mb-6"
              style="background-color:rgba(242,241,236,0.08); color:#f2f1ec; border:1px solid rgba(242,241,236,0.18);">
            <span class="w-1.5 h-1.5 rounded-full" style="background-color:#e4232b;"></span>
            Harga OTR Kendari
        </span>

        <h1 class="font-display text-3xl md:text-5xl font-extrabold tracking-tight leading-tight mb-4" style="color:#f2f1ec;">
            Pricelist BYD HAKA Kendari
        </h1>

        <p class="text-base md:text-lg max-w-2xl mx-auto leading-relaxed mb-7 md:mb-8" style="color:#e8e8ec;">
            Daftar harga lengkap semua model dan varian. Transparan, tanpa biaya tersembunyi.
        </p>

        <div class="inline-flex flex-wrap items-center justify-center gap-x-3 md:gap-x-4 gap-y-2 text-sm" style="color:#8d8d93;">
            <span><span class="font-semibold" style="color:#f2f1ec;">{{ $models->count() }}</span> Model</span>
            <span style="color:#3a3a42;">·</span>
            <span><span class="font-semibold" style="color:#f2f1ec;">{{ $totalVarian }}</span> Varian</span>
            <span style="color:#3a3a42;">·</span>
            <span>Harga OTR Kendari</span>
        </div>

    </div>
</section>

{{-- TABEL HARGA --}}
<section class="bg-neutral-50 py-12 md:py-20">
    <div class="max-w-5xl mx-auto px-5 md:px-6">

        @if($models->isEmpty())

            <div class="text-center py-20 bg-white rounded-2xl border border-neutral-200">
                <p class="text-neutral-500">Data harga belum tersedia.</p>
            </div>

        @else

            @foreach($models as $model)
                <div class="mb-6 md:mb-8 bg-white rounded-2xl overflow-hidden border border-neutral-200">

                    {{-- Header model --}}
                    <div class="p-5 md:p-7" style="border-bottom:1px solid #f0f0f0;">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 md:gap-5">

                            @if($model->thumbnail)
                                <div class="w-full sm:w-36 shrink-0 rounded-xl overflow-hidden bg-neutral-100 h-40 sm:h-[90px]">
                                    <img src="{{ asset('storage/' . $model->thumbnail) }}"
                                         alt="{{ $model->name }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                </div>
                            @endif

                            <div class="flex-1 min-w-0">
                                <span class="inline-block text-[10px] font-bold uppercase tracking-[0.15em] px-2.5 py-1 rounded-full mb-2"
                                      style="background-color:{{ $model->type_color }}; color:#f2f1ec;">
                                    {{ $model->type_label }}
                                </span>

                                <h2 class="font-display text-xl md:text-2xl font-extrabold tracking-tight text-neutral-900">
                                    {{ $model->name }}
                                </h2>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <a href="{{ route('models.show', $model) }}"
                                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-neutral-500 hover:text-neutral-900 transition-colors">
                                    Detail
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>

                                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya tertarik dengan ' . $model->name . '. Bisa dibantu info lengkapnya?') }}"
                                   target="_blank" rel="noopener"
                                   class="inline-flex items-center justify-center text-sm font-semibold px-5 py-2.5 rounded-full transition-opacity duration-300 hover:opacity-90"
                                   style="background-color:#e4232b; color:#f2f1ec;">
                                    Konsultasi
                                </a>
                            </div>

                        </div>
                    </div>

                    {{-- Daftar varian --}}
                    @if($model->variants->count())
                        <div class="p-2 md:p-4">
                            @foreach($model->variants as $variant)
                                @php
                                    $specs = is_array($variant->specs) ? array_slice($variant->specs, 0, 3, true) : [];
                                @endphp
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-3 px-3 md:px-5 py-4 rounded-xl {{ $loop->even ? 'bg-neutral-50' : '' }}">

                                    <div class="flex-1 min-w-0">
                                        <div class="font-display font-extrabold tracking-tight text-neutral-900 mb-1">
                                            {{ $variant->name }}
                                        </div>
                                        @if(count($specs))
                                            <div class="text-xs text-neutral-400 leading-relaxed">
                                                @foreach($specs as $key => $value)
                                                    <span>{{ is_array($value) ? implode(', ', $value) : $value }}</span>@if(!$loop->last) <span class="text-neutral-300 mx-0.5">·</span> @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <div class="font-display text-lg font-extrabold tracking-tight text-neutral-900 shrink-0">
                                        {{ $variant->formatted_price }}
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="px-5 md:px-8 py-6 text-sm text-neutral-400">
                            Harga belum tersedia. Hubungi kami untuk info terbaru.
                        </div>
                    @endif

                </div>
            @endforeach

            <p class="text-center text-sm text-neutral-400 mt-8 leading-relaxed">
                *Harga merupakan OTR Sulawesi Tenggara dan dapat berubah sewaktu-waktu.<br class="hidden sm:block">
                Hubungi tim sales kami untuk konfirmasi harga terkini di Kendari.
            </p>

        @endif

    </div>
</section>

{{-- CTA BAWAH --}}
<section class="py-14 md:py-20" style="background: radial-gradient(ellipse at 50% 50%, #1c1c22 0%, #0d0d0f 75%);">
    <div class="max-w-3xl mx-auto px-5 md:px-6 text-center">

        <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight mb-4" style="color:#f2f1ec;">
            Butuh simulasi kredit?
        </h2>

        <p class="text-base md:text-lg mb-8 max-w-lg mx-auto leading-relaxed" style="color:#8d8d93;">
            Tim sales kami siap bantu hitung DP, tenor, dan cicilan bulanan sesuai budget Anda.
        </p>

        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya mau simulasi kredit mobil BYD') }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 md:py-4 rounded-full transition-opacity duration-300 hover:opacity-90"
           style="background-color:#e4232b; color:#f2f1ec;">
            <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Konsultasi via WhatsApp
        </a>

    </div>
</section>

@push('schema')
@php
    $schemaItems = [];
    foreach ($models as $i => $m) {
        $item = [
            '@type' => 'Product',
            'name' => 'BYD ' . $m->name,
            'url' => route('models.show', $m),
        ];

        if ($m->variants->count()) {
            $item['offers'] = [
                '@type' => 'AggregateOffer',
                'priceCurrency' => 'IDR',
                'lowPrice' => (string) (int) $m->variants->min('price'),
                'highPrice' => (string) (int) $m->variants->max('price'),
                'offerCount' => (string) $m->variants->count(),
            ];
        }

        $schemaItems[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'item' => $item,
        ];
    }

    $schemaPricelist = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'Pricelist BYD HAKA Kendari',
        'itemListElement' => $schemaItems,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schemaPricelist, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@endsection