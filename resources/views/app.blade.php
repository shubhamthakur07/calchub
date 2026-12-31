<!DOCTYPE html>
<html lang="{{ $seo['lang'] ?? 'en-US' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="EzKGDe7nMDF5sVWvIbOYGVuV6Db-grkGKdyxscr7rJg" />
    <meta name="msvalidate.01" content="BE9F3F3679031C0476481D8CC30B61F4" />

    <title inertia>{{ $seo['title'] ?? 'SmartCalcTech – Free Online Calculators & Guides' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Fast, accurate, 100% browser-based calculators for US, UK & Canada users. Mortgage, auto loan, compound interest, BMI, Stripe fees, VAT/GST, salary, tip, and more.' }}">
    <meta name="robots" content="index, follow">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/favicon.svg">
    <meta name="theme-color" content="#0F6E56">
    <meta name="google-adsense-account" content="ca-pub-7211778841091994">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7211778841091994"
        crossorigin="anonymous"></script>
    @php
        $canonicalUrl = !empty($seo['canonical']) ? strtok($seo['canonical'], '?') : url()->current();
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}">

    @if(!empty($seo['hreflang']))
        @foreach($seo['hreflang'] as $lang => $href)
    <link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}">
        @endforeach
    @endif

    {{-- Open Graph --}}
    <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
    <meta property="og:site_name" content="SmartCalcTech">
    <meta property="og:title" content="{{ $seo['title'] ?? 'SmartCalcTech — Free Online Calculators' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? 'Fast, accurate, 100% browser-based calculators for US, UK & Canada users.' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? 'https://smartcalctech.com/' }}">
    <meta property="og:locale" content="{{ ($seo['lang'] ?? 'en-US') === 'en-GB' ? 'en_GB' : 'en_US' }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $seo['canonical'] ?? 'https://smartcalctech.com/' }}">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'SmartCalcTech — Free Online Calculators' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? 'Fast, accurate, 100% browser-based calculators for US, UK & Canada users.' }}">

    {{-- Preconnect Source Serif 4 & Source Sans 3 --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Source+Serif+4:opsz,wght@8..60,500;8..60,600;8..60,700&display=swap" rel="stylesheet">

    {{-- Theme boot script (prevents FOUC) --}}
    <script>
        (function () {
            try {
                const stored = localStorage.getItem('smartcalctech-theme') || localStorage.getItem('calchub-theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    {{-- Structured Data (JSON-LD) --}}
    @if(!empty($seo['jsonLd']))
        @foreach($seo['jsonLd'] as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="min-h-screen flex flex-col">
    @inertia
</body>
</html>
