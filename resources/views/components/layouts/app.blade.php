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
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            var storedScheme = localStorage.getItem('color-scheme');
            if (storedScheme === 'light' || storedScheme === 'dark') {
                document.querySelector('meta[name="color-scheme"]').content = storedScheme;
            }
        } catch (e) {}
    </script>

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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    @stack('structured-data')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900 transition-colors duration-300 selection:bg-teal-500/20 selection:text-teal-700 dark:bg-zinc-950 dark:text-zinc-100">
    {{-- Skip link for keyboard accessibility --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-brand-navy focus:px-4 focus:py-2 focus:text-xs focus:font-semibold focus:text-white">
        Skip to main content
    </a>

    @php
        $navItems = [
            ['label' => 'About', 'mobileLabel' => 'About DAS KAPITAL LIMITED', 'route' => 'about', 'match' => ['about']],
            ['label' => 'Services', 'mobileLabel' => 'Our Services', 'route' => 'services.index', 'match' => ['services.*']],
            ['label' => 'AI Studio', 'mobileLabel' => 'Interactive AI & Xero Studio', 'route' => 'ai-studio', 'match' => ['ai-studio']],
            ['label' => 'Industries', 'mobileLabel' => 'Industries', 'route' => 'sectors.index', 'match' => ['sectors.*']],
            ['label' => 'How We Work', 'mobileLabel' => 'How We Work', 'route' => 'process', 'match' => ['process']],
            ['label' => 'Insights', 'mobileLabel' => 'PNG Cloud Insights', 'route' => 'insights.index', 'match' => ['insights.*']],
            ['label' => 'Contact', 'mobileLabel' => 'Contact Port Moresby Desk', 'route' => 'contact', 'match' => ['contact']],
        ];
    @endphp

    {{-- Sticky Navigation Header --}}
    <header
        x-data="{ mobileOpen: false }"
        @keydown.escape.window="if (mobileOpen) { mobileOpen = false; $refs.menuToggle.focus() }"
        class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/90 backdrop-blur-md transition-colors dark:border-zinc-800/90 dark:bg-zinc-950/90"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="shrink-0 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-teal-deep dark:focus-visible:ring-brand-teal rounded-md">
                <x-dual-brand-logo :showCorporateMark="false" />
            </a>

            <nav aria-label="Primary Navigation" class="hidden items-center gap-5 xl:gap-7 text-xs font-semibold uppercase tracking-wider whitespace-nowrap lg:flex">
                @foreach($navItems as $item)
                    @php $isActive = request()->routeIs(...$item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if($isActive) aria-current="page" @endif
                        @class([
                            'relative py-1 transition-colors',
                            'text-brand-navy dark:text-teal-300 after:absolute after:inset-x-0 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-brand-teal' => $isActive,
                            'text-slate-600 hover:text-brand-teal-deep dark:text-zinc-300 dark:hover:text-teal-300' => ! $isActive,
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex shrink-0 items-center gap-2.5 whitespace-nowrap">
                <button
                    type="button"
                    onclick="window.toggleColorScheme()"
                    aria-label="Toggle color theme"
                    class="rounded-lg border border-slate-200 bg-slate-50 p-2 text-slate-700 transition-colors hover:bg-slate-100 cursor-pointer dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:bg-zinc-800"
                >
                    <span class="theme-icon-sun text-teal-300"><x-icon name="sun" class="h-4 w-4" /></span>
                    <span class="theme-icon-moon"><x-icon name="moon" class="h-4 w-4" /></span>
                </button>

                <button
                    type="button"
                    onclick="window.openNativeModal('profile-dialog')"
                    class="hidden items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-800 transition-colors hover:bg-slate-50 sm:inline-flex cursor-pointer dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:bg-zinc-800"
                >
                    <x-icon name="file-text" class="h-3.5 w-3.5 text-brand-teal" />
                    <span>Profile</span>
                </button>

                <button
                    type="button"
                    onclick="window.openConsultationModal('Cloud Bookkeeping & Xero Discovery')"
                    class="hidden rounded-lg bg-brand-navy px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-brand-navy-dark sm:inline-flex cursor-pointer dark:bg-teal-400 dark:text-zinc-950 dark:hover:bg-teal-300"
                >
                    Get Started
                </button>

                <button
                    type="button"
                    x-ref="menuToggle"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Toggle navigation menu"
                    class="rounded-lg border border-slate-200 p-2 text-slate-700 lg:hidden cursor-pointer dark:border-zinc-800 dark:text-zinc-200"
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
            class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden dark:border-zinc-800 dark:bg-zinc-950"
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
                            'font-semibold text-brand-teal-deep dark:text-brand-teal' => $isActive,
                            'hover:text-brand-teal-deep dark:hover:text-brand-teal' => ! $isActive,
                        ])
                    >
                        {{ $item['mobileLabel'] }}
                    </a>
                @endforeach

                <div class="flex gap-2.5 pt-2">
                    <button
                        type="button"
                        @click="mobileOpen = false; window.openNativeModal('profile-dialog')"
                        class="flex-1 rounded-lg border border-slate-300 py-2.5 text-xs font-semibold cursor-pointer dark:border-zinc-700"
                    >
                        Business Profile
                    </button>
                    <button
                        type="button"
                        @click="mobileOpen = false; window.openConsultationModal('Cloud Bookkeeping & Xero Discovery')"
                        class="flex-1 rounded-lg bg-brand-navy py-2.5 text-xs font-semibold text-white cursor-pointer"
                    >
                        Book Consultation
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <main id="main-content">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white py-10 text-xs text-slate-500 dark:border-zinc-900 dark:bg-zinc-950 dark:text-zinc-500">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <a href="{{ route('home') }}">
                <x-dual-brand-logo />
            </a>
            <div class="space-y-2 text-left sm:text-right leading-relaxed">
                <div class="flex flex-wrap gap-x-5 gap-y-1 sm:justify-end text-xs font-medium text-slate-600 dark:text-zinc-400">
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}" class="hover:text-brand-teal-deep dark:hover:text-teal-300">{{ $item['label'] }}</a>
                    @endforeach
                    <a href="{{ route('sitemap') }}" class="hover:text-brand-teal-deep dark:hover:text-teal-300">Sitemap</a>
                </div>
                <p class="font-semibold text-slate-700 dark:text-zinc-300">
                    DAS KAPITAL LIMITED &middot; {{ \App\Data\CorporateProfile::ADDRESS }}
                </p>
                <p>
                    Tel: {{ \App\Data\CorporateProfile::PHONE }} &middot; Email: {{ \App\Data\CorporateProfile::EMAIL }} &middot; &copy; {{ date('Y') }} DAS KAPITAL LIMITED. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    {{-- Native Modal 1: Complete Business Profile Document Reader --}}
    <dialog
        id="profile-dialog"
        closedby="any"
        aria-labelledby="profile-doc-title"
        class="m-auto max-h-[88vh] w-[calc(100%-2rem)] max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 text-slate-900 shadow-2xl dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-100"
    >
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4 dark:border-zinc-800">
            <div>
                <x-dual-brand-logo :compact="true" />
                <h2 id="profile-doc-title" class="mt-3 font-serif text-2xl font-medium">
                    DAS KAPITAL LIMITED &mdash; Business Profile
                </h2>
                <p class="mt-0.5 text-xs font-semibold uppercase tracking-wider text-brand-teal-deep dark:text-brand-teal">
                    Cloud Bookkeeping &middot; AI-Powered Financial Analytics
                </p>
            </div>
            <button
                type="button"
                onclick="window.closeNativeModal('profile-dialog')"
                aria-label="Close business profile modal"
                class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-zinc-800 cursor-pointer"
            >
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>

        <div class="mt-5 space-y-4 text-sm leading-relaxed text-slate-600 dark:text-zinc-400">
            <p>
                <strong class="text-slate-900 dark:text-white">Overview:</strong>
                DAS KAPITAL LIMITED is a trusted Port Moresby-based consulting firm with a long-standing track record in accounting, bookkeeping, finance, and business advisory services across Papua New Guinea.
            </p>
            <p>
                <strong class="text-slate-900 dark:text-white">Mission:</strong>
                {{ \App\Data\CorporateProfile::MISSION }}
            </p>
            <p>
                <strong class="text-slate-900 dark:text-white">Vision:</strong>
                {{ \App\Data\CorporateProfile::VISION }}
            </p>
            <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-4 dark:border-zinc-800 dark:bg-zinc-900/60">
                <div class="mb-2 text-xs font-semibold uppercase tracking-wider text-brand-navy dark:text-teal-300">
                    Port Moresby Contact Details
                </div>
                <ul class="space-y-1 text-xs">
                    <li><strong>Entity:</strong> {{ \App\Data\CorporateProfile::ENTITY_NAME }}</li>
                    <li><strong>Address:</strong> {{ \App\Data\CorporateProfile::ADDRESS }}</li>
                    <li><strong>Phone:</strong> {{ \App\Data\CorporateProfile::PHONE }}</li>
                    <li><strong>Email:</strong> {{ \App\Data\CorporateProfile::EMAIL }}</li>
                </ul>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4 dark:border-zinc-800">
            <button
                type="button"
                onclick="window.closeNativeModal('profile-dialog')"
                class="rounded-lg border border-slate-300 px-4 py-2.5 text-xs font-semibold hover:bg-slate-100 dark:border-zinc-700 dark:hover:bg-zinc-900 cursor-pointer"
            >
                Close
            </button>
            <button
                type="button"
                onclick="window.closeNativeModal('profile-dialog'); window.openConsultationModal('Business Profile & Service Consultation');"
                class="inline-flex items-center gap-1.5 rounded-lg bg-brand-teal px-4 py-2.5 text-xs font-semibold text-brand-navy hover:brightness-110 cursor-pointer"
            >
                <x-icon name="send" class="h-3.5 w-3.5" />
                <span>Contact DAS KAPITAL LIMITED</span>
            </button>
        </div>
    </dialog>

    {{-- Livewire Consultation Modal --}}
    <livewire:consultation-modal />

    @livewireScripts
</body>
</html>
