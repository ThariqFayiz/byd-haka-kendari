@extends('layouts.app')

@section('title', 'Hubungi Kami — BYD HAKA Kendari')
@section('meta_description', 'Konsultasi mobil listrik BYD di Kendari. Isi form dan tim sales kami akan menghubungi Anda via WhatsApp.')

@php
    $waNumber = '6285241670847';
@endphp

@section('content')

{{-- HERO DARK --}}
<section class="relative overflow-hidden" style="background: radial-gradient(ellipse at 30% 40%, #1c1c22 0%, #0d0d0f 70%);">
    <div class="relative max-w-6xl mx-auto px-5 md:px-6 py-11 md:py-16 text-center">

        <span class="inline-flex items-center gap-2 text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] md:tracking-[0.2em] px-3.5 md:px-4 py-2 rounded-full mb-5 md:mb-6"
              style="background-color:rgba(242,241,236,0.08); color:#f2f1ec; border:1px solid rgba(242,241,236,0.18);">
            <span class="w-1.5 h-1.5 rounded-full" style="background-color:#e4232b;"></span>
            Konsultasi Gratis
        </span>

        <h1 class="font-display text-3xl md:text-5xl font-extrabold tracking-tight leading-tight mb-3 md:mb-4" style="color:#f2f1ec;">
            Hubungi Kami
        </h1>

        <p class="text-base md:text-lg max-w-2xl mx-auto leading-relaxed" style="color:#e8e8ec;">
            Isi form di bawah, tim sales kami akan langsung menghubungi Anda via WhatsApp.
        </p>

    </div>
</section>

{{-- FORM + INFO --}}
<section class="bg-neutral-50 py-12 md:py-20">
    <div class="max-w-5xl mx-auto px-5 md:px-6">

        @if($errors->any())
            <div class="mb-6 md:mb-8 p-5 rounded-2xl" style="background-color:#fef2f2; border:1px solid #fecaca;">
                <div class="font-semibold mb-2" style="color:#e4232b;">Ada yang perlu diperbaiki:</div>
                <ul class="text-sm space-y-1" style="color:#b91c1c;">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-[1.3fr_1fr] gap-6 md:gap-8 items-start">

            {{-- FORM --}}
            <div class="bg-white rounded-2xl p-5 md:p-9 border border-neutral-200">

                <form action="{{ route('kontak.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-[0.15em] text-neutral-500 mb-2">
                            Nama Lengkap <span style="color:#e4232b;">*</span>
                        </label>
                        <input type="text" id="name" name="name" required
                               value="{{ old('name') }}"
                               placeholder="Nama Anda"
                               autocomplete="name"
                               class="w-full px-4 py-3.5 text-base rounded-xl border border-neutral-200 placeholder:text-neutral-400 focus:outline-none focus:border-neutral-900 transition-colors">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-[0.15em] text-neutral-500 mb-2">
                            Nomor WhatsApp <span style="color:#e4232b;">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" required
                               value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx"
                               inputmode="numeric"
                               autocomplete="tel"
                               class="w-full px-4 py-3.5 text-base rounded-xl border border-neutral-200 placeholder:text-neutral-400 focus:outline-none focus:border-neutral-900 transition-colors">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-[0.15em] text-neutral-500 mb-2">
                            Email <span class="text-neutral-300 normal-case tracking-normal font-normal">(opsional)</span>
                        </label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="email@contoh.com"
                               autocomplete="email"
                               class="w-full px-4 py-3.5 text-base rounded-xl border border-neutral-200 placeholder:text-neutral-400 focus:outline-none focus:border-neutral-900 transition-colors">
                    </div>

                    <div>
                        <label for="car_model_id" class="block text-xs font-bold uppercase tracking-[0.15em] text-neutral-500 mb-2">
                            Model yang Diminati
                        </label>
                        <div class="relative">
                            <select id="car_model_id" name="car_model_id"
                                    class="w-full px-4 py-3.5 pr-11 text-base rounded-xl border border-neutral-200 bg-white text-neutral-900 focus:outline-none focus:border-neutral-900 transition-colors appearance-none cursor-pointer">
                                <option value="">— Belum menentukan —</option>
                                @foreach($models as $model)
                                    <option value="{{ $model->id }}"
                                        @selected(old('car_model_id', $selectedModel) == $model->id)>
                                        {{ $model->name }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-neutral-400"
                                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-bold uppercase tracking-[0.15em] text-neutral-500 mb-2">
                            Pesan <span class="text-neutral-300 normal-case tracking-normal font-normal">(opsional)</span>
                        </label>
                        <textarea id="message" name="message" rows="4"
                                  placeholder="Contoh: Saya ingin tanya simulasi kredit dan jadwal test drive."
                                  class="w-full px-4 py-3.5 text-base rounded-xl border border-neutral-200 placeholder:text-neutral-400 focus:outline-none focus:border-neutral-900 transition-colors resize-none">{{ old('message') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center font-semibold px-6 md:px-8 py-4 rounded-full transition-opacity duration-300 hover:opacity-90"
                                style="background-color:#e4232b; color:#f2f1ec;">
                            <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            Kirim &amp; Lanjut ke WhatsApp
                        </button>

                        <p class="text-center text-xs text-neutral-400 leading-relaxed mt-4">
                            Setelah mengirim, Anda akan diarahkan ke WhatsApp untuk melanjutkan percakapan dengan tim sales kami.
                        </p>
                    </div>

                </form>

            </div>

            {{-- PANEL INFO --}}
            <aside class="rounded-2xl p-6 md:p-8 flex flex-col" style="background:#0d0d0f;">

                <h2 class="font-display text-lg md:text-xl font-extrabold tracking-tight mb-6 md:mb-7" style="color:#f2f1ec;">
                    Kunjungi Showroom
                </h2>

                <div class="mb-6">
                    <div class="text-[11px] font-bold uppercase tracking-[0.18em] mb-2" style="color:#8d8d93;">Alamat</div>
                    <p class="leading-relaxed" style="color:#e8e8ec;">
                        Anduonohu, Poasia<br>
                        Kota Kendari, Sulawesi Tenggara 93231
                    </p>
                </div>

                <div class="mb-6 pt-6" style="border-top:1px solid rgba(242,241,236,0.08);">
                    <div class="text-[11px] font-bold uppercase tracking-[0.18em] mb-2" style="color:#8d8d93;">Jam Operasional</div>
                    <p class="leading-relaxed" style="color:#e8e8ec;">
                        Senin – Sabtu<br>
                        08.00 – 17.00 WITA
                    </p>
                </div>

                <div class="mb-7 md:mb-8 pt-6" style="border-top:1px solid rgba(242,241,236,0.08);">
                    <div class="text-[11px] font-bold uppercase tracking-[0.18em] mb-2" style="color:#8d8d93;">Telepon</div>
                    <a href="tel:+6285241670847" class="hover:opacity-70 transition-opacity" style="color:#e8e8ec;">
                        0852-4167-0847
                    </a>
                </div>

                <div class="mt-auto flex flex-col gap-3">
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo BYD HAKA Kendari, saya mau tanya soal mobil BYD') }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center font-semibold px-6 py-3.5 rounded-full transition-opacity duration-300 hover:opacity-90"
                       style="background-color:#f2f1ec; color:#0d0d0f;">
                        Chat WhatsApp Langsung
                    </a>

                    <a href="https://maps.app.goo.gl/qc1LAak8oqgAsA3L7"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 text-sm font-semibold py-3 rounded-full transition-colors duration-300 hover:bg-white/5"
                       style="border:1px solid rgba(242,241,236,0.18); color:#f2f1ec;">
                        Lihat Peta
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                </div>

            </aside>

        </div>

    </div>
</section>

@endsection