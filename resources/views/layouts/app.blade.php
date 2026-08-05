<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

    <title>@yield('title', 'BYD HAKA Kendari')</title>
    <meta name="description" content="@yield('meta_description', 'Dealer resmi BYD di Kendari.')">
    <link rel="canonical" href="{{ url()->current() }}">
    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Open Graph (WhatsApp, Facebook) --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="BYD HAKA Kendari">
    <meta property="og:locale" content="id_ID">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'BYD HAKA Kendari — Dealer Resmi Mobil Listrik Sulawesi Tenggara')">
    <meta property="og:description" content="@yield('meta_description', 'Dealer resmi BYD di Kendari.')">
    <meta property="og:image" content="@yield('og_image', asset('images/hero-1.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'BYD HAKA Kendari')">
    <meta name="twitter:description" content="@yield('meta_description', 'Dealer resmi BYD di Kendari.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero-1.jpg'))">

    @vite(['resources/css/app.css'])

    <style>
        .font-display {
            font-family: 'Sora', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            color: #27272a;
        }
        .article-body {
            font-size: 1.075rem;
            line-height: 1.85;
            color: #3f3f46;
        }
        .article-body > *:first-child { margin-top: 0; }
        .article-body p { margin-bottom: 1.5rem; }
        .article-body img {
            display: block;
            width: 100%;
            max-height: 460px;
            object-fit: cover;
            border-radius: 12px;
            margin: 2.5rem 0;
            box-shadow: 0 8px 30px rgba(0,0,0,0.10);
        }
        .article-body h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #18181b;
            margin-top: 3rem;
            margin-bottom: 1rem;
            line-height: 1.3;
            letter-spacing: -0.01em;
        }
        .article-body h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #18181b;
            margin-top: 2.25rem;
            margin-bottom: 0.75rem;
        }
        .article-body ul, .article-body ol { margin: 1.5rem 0; padding-left: 1.5rem; }
        .article-body li { margin-bottom: 0.6rem; }
        .article-body ul { list-style: disc; }
        .article-body ol { list-style: decimal; }
        .article-body a {
            color: #e4232b;
            text-decoration: underline;
            text-underline-offset: 2px;
            font-weight: 500;
        }
        .article-body strong { color: #18181b; font-weight: 600; }
        .article-body blockquote {
            border-left: 3px solid #e4232b;
            padding-left: 1.25rem;
            margin: 2rem 0;
            font-style: italic;
            color: #52525b;
        }
        .article-body .attachment__caption,
        .article-body figcaption.attachment__caption { display: none !important; }

        @media (max-width: 640px) {
            .article-body { font-size: 1rem; line-height: 1.75; }
            .article-body h2 { font-size: 1.3rem; margin-top: 2.25rem; }
            .article-body h3 { font-size: 1.1rem; margin-top: 1.75rem; }
            .article-body img { margin: 1.75rem 0; }
        }

        /* Nav aktif */
        .nav-link {
            position: relative;
            color: #71717a;
            transition: color .25s ease;
        }
        .nav-link:hover { color: #e4232b; }
        .nav-link.is-active { color: #18181b; }
        .nav-link.is-active::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -6px;
            height: 2px;
            background: #e4232b;
            border-radius: 2px;
        }

        /* Fade-in saat scroll */
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .7s cubic-bezier(.16,1,.3,1), transform .7s cubic-bezier(.16,1,.3,1);
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
        }

        /* Accordion FAQ */
        details > summary::-webkit-details-marker { display: none; }
        details > summary::marker { content: ''; }

        /* Cegah scroll horizontal di mobile */
        html, body { overflow-x: hidden; }
    </style>
</head>
<body class="bg-white text-gray-900">

    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md" style="border-bottom:1px solid #f0f0f0;">
        <nav class="max-w-6xl mx-auto flex items-center justify-between px-5 md:px-6 py-4 md:py-5">

            <a href="{{ url('/') }}" class="font-display font-extrabold text-base md:text-lg tracking-tight text-neutral-900">
                BYD HAKA Kendari
            </a>

            {{-- Menu desktop --}}
            <div class="hidden md:flex items-center gap-7 text-sm font-semibold">
                <a href="{{ url('/') }}"
                   class="nav-link {{ request()->is('/') ? 'is-active' : '' }}">Home</a>

                <a href="{{ route('models.index') }}"
                   class="nav-link {{ request()->is('models*') ? 'is-active' : '' }}">Model</a>

                <a href="{{ route('pricelist') }}"
                   class="nav-link {{ request()->is('pricelist*') ? 'is-active' : '' }}">Pricelist</a>

                <a href="{{ route('blog.index') }}"
                   class="nav-link {{ request()->is('blog*') ? 'is-active' : '' }}">Blog</a>

                <a href="{{ route('faq') }}"
                   class="nav-link {{ request()->is('faq*') ? 'is-active' : '' }}">FAQ</a>

                <a href="{{ route('kontak') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-full transition-opacity duration-300 hover:opacity-90"
                   style="background-color:#e4232b; color:#f2f1ec;">
                    Hubungi Kami
                </a>
            </div>

            {{-- Tombol menu mobile --}}
            <button type="button"
                    onclick="document.getElementById('mobileMenu').classList.toggle('hidden')"
                    class="md:hidden p-2 -mr-2 text-neutral-900"
                    aria-label="Buka menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

        </nav>

        {{-- Menu mobile --}}
        <div id="mobileMenu" class="hidden md:hidden px-5 pb-5" style="border-top:1px solid #f0f0f0;">
            <div class="flex flex-col gap-1 pt-4 text-sm font-semibold">
                <a href="{{ url('/') }}" class="py-3 text-neutral-600 hover:text-red-600 transition">Home</a>
                <a href="{{ route('models.index') }}" class="py-3 text-neutral-600 hover:text-red-600 transition">Model</a>
                <a href="{{ route('pricelist') }}" class="py-3 text-neutral-600 hover:text-red-600 transition">Pricelist</a>
                <a href="{{ route('blog.index') }}" class="py-3 text-neutral-600 hover:text-red-600 transition">Blog</a>
                <a href="{{ route('faq') }}" class="py-3 text-neutral-600 hover:text-red-600 transition">FAQ</a>
                <a href="{{ route('kontak') }}" class="mt-3 inline-flex items-center justify-center px-5 py-3.5 rounded-full"
                   style="background-color:#e4232b; color:#f2f1ec;">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer style="background:#0d0d0f;">
        <div class="max-w-6xl mx-auto px-5 md:px-6 py-12 md:py-16">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-9 md:gap-8 pb-10 md:pb-12" style="border-bottom:1px solid rgba(242,241,236,0.08);">

                <div class="md:col-span-2">
                    <div class="font-display font-extrabold text-xl tracking-tight mb-3" style="color:#f2f1ec;">
                        BYD HAKA Kendari
                    </div>
                    <p class="text-sm leading-relaxed max-w-xs" style="color:#8d8d93;">
                        Dealer resmi mobil listrik BYD untuk wilayah Sulawesi Tenggara.
                    </p>
                </div>

                <div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.18em] mb-4" style="color:#8d8d93;">Jelajahi</div>
                    <div class="flex flex-col gap-2.5 text-sm">
                        <a href="{{ route('models.index') }}" class="transition-opacity hover:opacity-60" style="color:#f2f1ec;">Model Mobil</a>
                        <a href="{{ route('pricelist') }}" class="transition-opacity hover:opacity-60" style="color:#f2f1ec;">Pricelist</a>
                        <a href="{{ route('blog.index') }}" class="transition-opacity hover:opacity-60" style="color:#f2f1ec;">Blog</a>
                        <a href="{{ route('faq') }}" class="transition-opacity hover:opacity-60" style="color:#f2f1ec;">FAQ</a>
                    </div>
                </div>

                <div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.18em] mb-4" style="color:#8d8d93;">Kontak</div>
                    <div class="flex flex-col gap-2.5 text-sm">
                        <a href="tel:+6285241670847" class="transition-opacity hover:opacity-60" style="color:#f2f1ec;">
                            0852-4167-0847
                        </a>
                        <a href="https://wa.me/6285241670847?text={{ urlencode('Halo BYD HAKA Kendari, saya mau tanya soal mobil BYD') }}"
                           target="_blank" rel="noopener"
                           class="transition-opacity hover:opacity-60" style="color:#f2f1ec;">WhatsApp</a>
                        <a href="https://maps.app.goo.gl/qc1LAak8oqgAsA3L7"
                           target="_blank" rel="noopener"
                           class="transition-opacity hover:opacity-60" style="color:#f2f1ec;">Lokasi Showroom</a>
                        <a href="{{ route('kontak') }}" class="transition-opacity hover:opacity-60" style="color:#f2f1ec;">Test Drive</a>
                    </div>
                </div>

            </div>

            {{-- SOSIAL MEDIA --}}
            <div class="flex items-center gap-3 pt-8">
                <a href="https://instagram.com/umy_kalsum"
                   target="_blank" rel="noopener"
                   aria-label="Instagram BYD HAKA Kendari"
                   class="w-10 h-10 rounded-full flex items-center justify-center transition-colors duration-300 hover:bg-white/10"
                   style="border:1px solid rgba(242,241,236,0.18);">
                    <svg class="w-5 h-5" fill="#f2f1ec" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                    </svg>
                </a>

                <a href="https://tiktok.com/@umykalsumbyd1"
                   target="_blank" rel="noopener"
                   aria-label="TikTok BYD HAKA Kendari"
                   class="w-10 h-10 rounded-full flex items-center justify-center transition-colors duration-300 hover:bg-white/10"
                   style="border:1px solid rgba(242,241,236,0.18);">
                    <svg class="w-5 h-5" fill="#f2f1ec" viewBox="0 0 24 24">
                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                    </svg>
                </a>
            </div>

            <div class="pt-8 mt-8 flex flex-col md:flex-row justify-between gap-3 text-xs" style="border-top:1px solid rgba(242,241,236,0.08); color:#8d8d93;">
                <p>&copy; {{ date('Y') }} BYD HAKA Kendari. Dealer resmi Sulawesi Tenggara.</p>
                <p>
                    Dibuat oleh
                    <a href="https://wa.me/6282296004357?text={{ urlencode('Halo, saya lihat website BYD HAKA Kendari. Saya tertarik untuk buat website juga.') }}"
                       target="_blank" rel="noopener"
                       class="font-semibold hover:opacity-70 transition-opacity" style="color:#f2f1ec;">
                        Thariq Fayiz
                    </a>
                </p>
            </div>

        </div>
    </footer>

    {{-- FLOATING WHATSAPP --}}
    <a href="https://wa.me/6285241670847?text={{ urlencode('Halo BYD HAKA Kendari, saya mau tanya soal mobil BYD') }}"
       target="_blank"
       rel="noopener"
       aria-label="Hubungi via WhatsApp"
       class="fixed z-50 flex items-center justify-center rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-0.5"
       style="bottom:20px; right:20px; width:56px; height:56px; background-color:#25D366;">
        <svg class="w-7 h-7" fill="#ffffff" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
    </a>

    {{-- SCHEMA: LocalBusiness --}}
    @php
        $schemaLocalBusiness = [
            '@context' => 'https://schema.org',
            '@type' => 'AutoDealer',
            'name' => 'BYD HAKA Kendari',
            'alternateName' => 'BYD Kendari',
            'description' => 'Dealer resmi mobil listrik BYD untuk wilayah Sulawesi Tenggara.',
            'url' => url('/'),
            'hasMap' => 'https://maps.app.goo.gl/qc1LAak8oqgAsA3L7',
            'image' => asset('images/hero-1.jpg'),
            'telephone' => '+6285241670847',
            'sameAs' => [
                'https://instagram.com/umy_kalsum',
                'https://tiktok.com/@umykalsumbyd1',
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Anduonohu, Poasia',
                'addressLocality' => 'Kendari',
                'addressRegion' => 'Sulawesi Tenggara',
                'postalCode' => '93231',
                'addressCountry' => 'ID',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => -3.9975425,
                'longitude' => 122.5340,
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                    'opens' => '08:00',
                    'closes' => '17:00',
                ],
            ],
            'brand' => ['@type' => 'Brand', 'name' => 'BYD'],
            'areaServed' => ['@type' => 'State', 'name' => 'Sulawesi Tenggara'],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaLocalBusiness, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    {{-- Fade-in saat scroll --}}
    <script>
    (function () {
        var items = document.querySelectorAll('.reveal');
        if (!items.length) return;

        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

        items.forEach(function (el) { io.observe(el); });
    })();
    </script>

    @stack('schema')
    @stack('scripts')

</body>
</html>