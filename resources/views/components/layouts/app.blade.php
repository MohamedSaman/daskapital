@props([
    'title' => 'Das Kapital Limited',
    'description' => 'Books kept up to date in Xero, with reports in plain language, for businesses in Papua New Guinea. Based in Port Moresby.',
    'canonical' => null,
    'ogImage' => '/images/og-das-kapital.png',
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
    <meta property="og:site_name" content="{{ \App\Data\CorporateProfile::ENTITY_NAME }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    {{-- Temporary favicon (navy square, white D) until the client supplies a square mark. --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preload" href="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource/instrument-sans/files/instrument-sans-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource/schibsted-grotesk/files/schibsted-grotesk-latin-600-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css'])
    @livewireStyles

    @stack('structured-data')
</head>
<body class="min-h-screen pb-14 lg:pb-0 bg-page text-ink selection:bg-teal-500/20 selection:text-teal-700">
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
        class="sticky top-0 z-40 border-b border-rule bg-white"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-3.5 lg:px-8">
            <a href="{{ route('home') }}" class="shrink-0 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-teal-deep rounded-md">
                <x-brand-logo header />
            </a>

            <nav aria-label="Primary Navigation" class="hidden items-center gap-5 xl:gap-7 text-[15px] font-medium whitespace-nowrap lg:flex">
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
                    class="hidden h-12 items-center rounded-lg bg-brand-navy px-5 text-base font-semibold text-white transition-colors hover:bg-brand-navy-dark sm:inline-flex"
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
                    class="rounded-lg border border-slate-200 p-2 text-ink lg:hidden cursor-pointer"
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
            class="border-t border-slate-200 bg-white px-6 py-4 lg:hidden"
        >
            <nav aria-label="Mobile Navigation" class="flex flex-col space-y-2.5 text-[15px] font-medium">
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
    <footer class="border-t border-rule bg-white py-12 text-sm text-slate-600">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-6 lg:grid-cols-12 lg:px-8">
            <div class="space-y-3 lg:col-span-6">
                <a href="{{ route('home') }}" class="inline-block">
                    <x-brand-logo />
                </a>
                <p>Das Kapital Limited, Port Moresby, Papua New Guinea.</p>
                <p>{{ \App\Data\CorporateProfile::ADDRESS }}.</p>
                <p>Phone: <a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="text-ink underline underline-offset-2">{{ \App\Data\CorporateProfile::PHONE }}</a></p>
                <p>
                    Email: <a href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}" class="text-ink underline underline-offset-2">{{ \App\Data\CorporateProfile::EMAIL }}</a>
                    {{ \App\Support\Copy::mark('[To confirm: business email on daskapitalpng.com]') }}
                </p>
                <p>&copy; {{ date('Y') }} {{ \App\Data\CorporateProfile::ENTITY_NAME }}</p>
            </div>

            <nav aria-label="Footer" class="grid grid-cols-1 gap-x-8 gap-y-2.5 sm:grid-cols-2 lg:col-span-6">
                @foreach([
                    ['Cloud bookkeeping', route('services.show', 'cloud-bookkeeping-png')],
                    ['AI-aided financial analytics', route('services.show', 'ai-financial-analytics')],
                    ['Xero setup and migration', route('services.show', 'xero-setup-migration')],
                    ['Advisory and outsourced support', route('services.show', 'advisory-outsourced-support')],
                    ['Industries', route('sectors.index')],
                    ['How we work', route('process')],
                    ['About', route('about')],
                    ['Insights', route('insights.index')],
                    ['Contact', route('contact')],
                    ['Privacy policy', route('privacy-policy')],
                ] as [$label, $url])
                    <a href="{{ $url }}" class="text-ink hover:text-brand-teal-deep">{{ $label }}</a>
                @endforeach
            </nav>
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
