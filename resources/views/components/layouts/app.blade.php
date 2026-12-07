@props([
    'title' => 'DAS KAPITAL LIMITED | Kapital PNG — Cloud Bookkeeping & AI-Aided Financial Analytics',
    'description' => 'Port Moresby-based Xero cloud bookkeeping, AI-aided financial analytics, accounting setup & migration, and business advisory for Papua New Guinea SMEs.',
    'canonical' => null,
    'ogImage' => '/images/logo-das-kapital.png',
    'ogType' => 'website',
    'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
])

@php
    $canonicalUrl = $canonical ?? url()->current();
    $ogImageUrl = str_starts_with($ogImage, 'http') ? $ogImage : asset(ltrim($ogImage, '/'));
@endphp

<!DOCTYPE html>
<html lang="en-PG" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="en-PG" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">

    {{-- Geo & Local PNG Signals --}}
    <meta name="geo.region" content="PG-NCD">
    <meta name="geo.placename" content="Port Moresby">

    {{-- Open Graph / Social --}}
    <meta property="og:locale" content="en_PG">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="DAS KAPITAL LIMITED · Kapital PNG">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    <link rel="icon" type="image/png" href="{{ asset('images/logo-das-kapital.png') }}">

    <link rel="preload" href="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource/instrument-sans/files/instrument-sans-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css'])
    @livewireStyles

    @stack('structured-data')
</head>
<body class="min-h-screen pb-14 lg:pb-0 bg-[#F8FAFC] text-slate-900 selection:bg-teal-500/20 selection:text-teal-700">
    {{-- Skip link for keyboard accessibility --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-brand-navy focus:px-4 focus:py-2 focus:text-xs focus:font-semibold focus:text-white">
        Skip to main content
    </a>

    @php
        $navItems = [
            ['label' => 'Services', 'route' => 'services.index', 'match' => ['services.*']],
            ['label' => 'Industries', 'route' => 'sectors.index', 'match' => ['sectors.*']],
            ['label' => 'How we work', 'route' => 'process', 'match' => ['process']],
            ['label' => 'About', 'route' => 'about', 'match' => ['about']],
            ['label' => 'Insights', 'route' => 'insights.index', 'match' => ['insights.*']],
            ['label' => 'Contact', 'route' => 'contact', 'match' => ['contact']],
        ];
    @endphp

    {{-- Sticky Navigation Header --}}
    <header
        x-data="{ mobileOpen: false }"
        @keydown.escape.window="if (mobileOpen) { mobileOpen = false; $refs.menuToggle.focus() }"
        class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/90 backdrop-blur-md transition-colors"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="shrink-0 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-teal-deep rounded-md">
                <x-dual-brand-logo :showCorporateMark="false" />
            </a>

            <nav aria-label="Primary Navigation" class="hidden items-center gap-5 xl:gap-7 text-sm font-medium whitespace-nowrap lg:flex">
                @foreach($navItems as $item)
                    @php $isActive = request()->routeIs(...$item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if($isActive) aria-current="page" @endif
                        @class([
                            'relative py-1 transition-colors',
                            'text-brand-navy after:absolute after:inset-x-0 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-brand-teal' => $isActive,
                            'text-slate-600 hover:text-brand-teal-deep' => ! $isActive,
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex shrink-0 items-center gap-2.5 whitespace-nowrap">
                <a
                    href="{{ route('book-assessment') }}"
                    class="hidden rounded-lg bg-brand-navy px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-navy-dark sm:inline-flex"
                >
                    Book a free assessment
                </a>

                <button
                    type="button"
                    x-ref="menuToggle"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Toggle navigation menu"
                    class="rounded-lg border border-slate-200 p-2 text-slate-700 lg:hidden cursor-pointer"
                >
                    <span x-show="!mobileOpen"><x-icon name="menu" class="h-5 w-5" /></span>
                    <span x-show="mobileOpen" x-cloak><x-icon name="x" class="h-5 w-5" /></span>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div
            id="mobile-nav-drawer"
            x-show="mobileOpen"
            x-cloak
            class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden"
        >
            <nav aria-label="Mobile Navigation" class="flex flex-col space-y-2.5 text-sm font-medium">
                @foreach($navItems as $item)
                    @php $isActive = request()->routeIs(...$item['match']); @endphp
                    <a
                        @click="mobileOpen = false"
                        href="{{ route($item['route']) }}"
                        @if($isActive) aria-current="page" @endif
                        @class([
                            'py-1.5 transition-colors',
                            'font-semibold text-brand-teal-deep' => $isActive,
                            'hover:text-brand-teal-deep' => ! $isActive,
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="main-content">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white py-10 text-xs text-slate-500">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <a href="{{ route('home') }}">
                <x-dual-brand-logo />
            </a>
            <div class="space-y-2 text-left sm:text-right leading-relaxed">
                <div class="flex flex-wrap gap-x-5 gap-y-1 sm:justify-end text-xs font-medium text-slate-600">
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}" class="hover:text-brand-teal-deep">{{ $item['label'] }}</a>
                    @endforeach
                    <a href="{{ route('sitemap') }}" class="hover:text-brand-teal-deep">Sitemap</a>
                </div>
                <p class="font-semibold text-slate-700">
                    DAS KAPITAL LIMITED &middot; {{ \App\Data\CorporateProfile::ADDRESS }}
                </p>
                <p>
                    Tel: {{ \App\Data\CorporateProfile::PHONE }} &middot; Email: {{ \App\Data\CorporateProfile::EMAIL }} &middot; &copy; {{ date('Y') }} DAS KAPITAL LIMITED. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    {{-- Mobile bottom bar: call, WhatsApp, book. Hidden from lg up, where the header button shows. --}}
    <nav aria-label="Quick contact" class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-rule bg-white text-sm font-semibold lg:hidden">
        <a href="tel:+67575388212" class="flex items-center justify-center gap-2 py-3.5 text-brand-navy">
            <x-icon name="phone" class="h-4 w-4" />
            Call
        </a>
        <a href="https://wa.me/67575388212" class="flex items-center justify-center gap-2 border-x border-rule py-3.5 text-brand-navy">
            <x-icon name="message-circle" class="h-4 w-4" />
            WhatsApp
        </a>
        <a href="{{ route('book-assessment') }}" class="flex items-center justify-center bg-brand-navy py-3.5 text-white">
            Book
        </a>
    </nav>

    @livewireScripts
</body>
</html>
