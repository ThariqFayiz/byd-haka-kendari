@extends('layouts.app')

@section('title', 'FAQ — Pertanyaan Seputar Mobil Listrik BYD di Kendari')
@section('meta_description', 'Jawaban pertanyaan umum seputar mobil listrik BYD di Kendari: harga, garansi baterai, biaya charging, servis, dan test drive.')

@php
    $waNumber = '6285241670847';
    $groupLabels = [
        'umum' => 'Umum',
        'harga' => 'Harga & Pembelian',
        'baterai' => 'Baterai & Charging',
        'servis' => 'Servis & Garansi',
    ];
    $totalFaq = $faqs->flatten()->count();
@endphp

@section('content')

{{-- HERO DARK --}}
<section class="relative overflow-hidden" style="background: radial-gradient(ellipse at 30% 40%, #1c1c22 0%, #0d0d0f 70%);">
    <div class="relative max-w-6xl mx-auto px-5 md:px-6 py-11 md:py-16 text-center">

        <span class="inline-flex items-center gap-2 text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] md:tracking-[0.2em] px-3.5 md:px-4 py-2 rounded-full mb-5 md:mb-6"
              style="background-color:rgba(242,241,236,0.08); color:#f2f1ec; border:1px solid rgba(242,241,236,0.18);">
            <span class="w-1.5 h-1.5 rounded-full" style="background-color:#e4232b;"></span>
            Pertanyaan Umum
        </span>

        <h1 class="font-display text-3xl md:text-5xl font-extrabold tracking-tight leading-tight mb-3 md:mb-4" style="color:#f2f1ec;">
            Yang Sering Ditanyakan
        </h1>

        <p class="text-base md:text-lg max-w-2xl mx-auto leading-relaxed" style="color:#e8e8ec;">
            Jawaban untuk pertanyaan paling umum seputar mobil listrik BYD di Kendari.
        </p>

    </div>
</section>

{{-- DAFTAR FAQ --}}
<section class="bg-neutral-50 py-12 md:py-20">
    <div class="max-w-3xl mx-auto px-5 md:px-6">

        @if($totalFaq === 0)

            <div class="text-center py-16 md:py-20 bg-white rounded-2xl border border-neutral-200">
                <p class="text-neutral-500">Belum ada pertanyaan.</p>
            </div>

        @else

            @foreach($faqs as $group => $items)
                <div class="mb-8 md:mb-10">

                    <h2 class="font-display text-lg md:text-xl font-extrabold tracking-tight text-neutral-900 mb-4 md:mb-5">
                        {{ $groupLabels[$group] ?? 'Umum' }}
                    </h2>

                    <div class="space-y-3">
                        @foreach($items as $faq)
                            <details class="group bg-white rounded-2xl border border-neutral-200 overflow-hidden">
                                <summary class="flex items-center justify-between gap-4 px-5 md:px-6 py-4 md:py-5 cursor-pointer list-none">
                                    <span class="font-semibold text-neutral-900 leading-snug text-sm md:text-base">
                                        {{ $faq->question }}
                                    </span>
                                    <span class="w-8 h-8 shrink-0 rounded-full flex items-center justify-center bg-neutral-100 transition-transform duration-300 group-open:rotate-45">
                                        <svg class="w-4 h-4 text-neutral-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </span>
                                </summary>
                                <div class="px-5 md:px-6 pb-5 md:pb-6 -mt-1">
                                    <div class="pt-4 text-sm md:text-base text-neutral-600 leading-relaxed" style="border-top:1px solid #f0f0f0;">
                                        {!! nl2br(e($faq->answer)) !!}
                                    </div>
                                </div>
                            </details>
                        @endforeach
                    </div>

                </div>
            @endforeach

        @endif

    </div>
</section>

{{-- CTA BAWAH --}}
<section class="py-14 md:py-20" style="background: radial-gradient(ellipse at 50% 50%, #1c1c22 0%, #0d0d0f 75%);">
    <div class="max-w-3xl mx-auto px-5 md:px-6 text-center">

        <h2 class="font-display text-2xl md:text-4xl font-extrabold tracking-tight mb-4" style="color:#f2f1ec;">
            Masih ada pertanyaan?
        </h2>

        <p class="text-base md:text-lg mb-8 max-w-lg mx-auto leading-relaxed" style="color:#8d8d93;">
            Tim sales BYD HAKA Kendari siap membantu menjawab langsung via WhatsApp.
        </p>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya mau tanya soal mobil BYD') }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 md:py-4 rounded-full transition-opacity duration-300 hover:opacity-90"
               style="background-color:#e4232b; color:#f2f1ec;">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Tanya via WhatsApp
            </a>

            <a href="{{ route('kontak') }}"
               class="inline-flex items-center justify-center font-semibold px-7 md:px-8 py-3.5 md:py-4 rounded-full transition-all duration-300 hover:bg-white/5"
               style="border:1px solid rgba(242,241,236,0.18); color:#f2f1ec;">
                Isi Form Kontak
            </a>
        </div>

    </div>
</section>

@push('schema')
@php
    $faqEntities = [];
    foreach ($faqs->flatten() as $faq) {
        $faqEntities[] = [
            '@type' => 'Question',
            'name' => $faq->question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq->answer,
            ],
        ];
    }

    $schemaFaq = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqEntities,
    ];
@endphp
@if(count($faqEntities))
<script type="application/ld+json">{!! json_encode($schemaFaq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@endpush

@endsection