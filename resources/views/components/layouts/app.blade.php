@props([
    'title' => 'Das Kapital Limited',
    'description' => 'Books kept up to date on cloud accounting platforms, with reports in plain language, for businesses in Papua New Guinea. Based in Port Moresby.',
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

    {{-- Favicons: the sky-blue DAS box from the logo, centred on white. --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preload" href="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource/instrument-sans/files/instrument-sans-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource/schibsted-grotesk/files/schibsted-grotesk-latin-600-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css'])
    @livewireStyles

    @stack('structured-data')
</head>
<body class="min-h-screen bg-page text-ink selection:bg-brand-tint-strong selection:text-brand-primary-dark">
    {{-- Skip link for keyboard accessibility --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-brand-primary focus:px-4 focus:py-2 focus:text-xs focus:font-semibold focus:text-white">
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
            <a href="{{ route('home') }}" class="shrink-0 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-primary rounded-md">
                <x-brand-logo />
            </a>

            <nav aria-label="Primary Navigation" class="hidden items-center gap-5 xl:gap-7 text-[15px] font-medium whitespace-nowrap lg:flex">
                @foreach($navItems as $item)
                    @php $isActive = request()->routeIs(...$item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if($isActive) aria-current="page" @endif
                        @class([
                            'relative py-1 transition-colors',
                            'text-ink after:absolute after:inset-x-0 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-brand-accent' => $isActive,
                            'text-slate-600 hover:text-brand-primary' => ! $isActive,
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex shrink-0 items-center gap-2.5 whitespace-nowrap">
                <a
                    href="{{ route('book-assessment') }}" data-quick-booking
                    class="hidden h-12 items-center rounded-lg bg-brand-primary px-5 text-base font-semibold text-white transition-colors hover:bg-brand-primary-dark sm:inline-flex"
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
                            'font-semibold text-brand-primary' => $isActive,
                            'hover:text-brand-primary' => ! $isActive,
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

    {{-- Footer: brand-footer, directly under the light closing section, with a 1px white/10 top border.
         Desktop four columns; tablet brand and contact on top, services and company below;
         mobile one column with services and company side by side. On mobile its bottom padding
         clears the fixed quick-contact bar. --}}
    @php
        $footerLink = 'text-white/80 underline-offset-4 transition-colors hover:text-white hover:underline';
    @endphp
    <footer class="border-t border-white/10 bg-brand-footer pb-14 text-sm lg:pb-0">
        <div class="mx-auto max-w-7xl px-6 pt-16 lg:px-8">
            <div class="footer-columns grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-4">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="inline-block">
                        <x-brand-logo light />
                    </a>
                    <p class="mt-4 max-w-xs leading-relaxed text-white/70">Cloud bookkeeping and AI-aided analytics for businesses in Papua New Guinea.</p>
                </div>

                <div class="footer-nav grid grid-cols-2 gap-12 md:order-3 md:col-span-2 lg:contents">
                    <nav aria-labelledby="footer-services" class="lg:order-2">
                        <h2 id="footer-services" class="text-sm font-semibold text-white">Services</h2>
                        <ul class="mt-4 space-y-3">
                            @foreach([
                                ['Cloud bookkeeping', route('services.show', 'cloud-bookkeeping-png')],
                                ['AI-aided financial analytics', route('services.show', 'ai-financial-analytics')],
                                ['Xero setup and migration', route('services.show', 'xero-setup-migration')],
                                ['Advisory and outsourced support', route('services.show', 'advisory-outsourced-support')],
                            ] as [$label, $url])
                                <li><a href="{{ $url }}" class="{{ $footerLink }}">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </nav>

                    <nav aria-labelledby="footer-company" class="lg:order-3">
                        <h2 id="footer-company" class="text-sm font-semibold text-white">Company</h2>
                        <ul class="mt-4 space-y-3">
                            @foreach([
                                ['Industries', route('sectors.index')],
                                ['How we work', route('process')],
                                ['About', route('about')],
                                ['Insights', route('insights.index')],
                                ['Contact', route('contact')],
                            ] as [$label, $url])
                                <li><a href="{{ $url }}" class="{{ $footerLink }}">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                </div>

                <div class="footer-contact md:order-2 lg:order-4">
                    <h2 class="text-sm font-semibold text-white">Contact</h2>
                    <ul class="mt-4 space-y-3">
                        <li class="flex items-start gap-3">
                            <x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-brand-tint-strong" />
                            <a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="{{ $footerLink }}">{{ \App\Data\CorporateProfile::PHONE }}</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-brand-tint-strong" />
                            <a href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}" class="break-all {{ $footerLink }}">{{ \App\Data\CorporateProfile::EMAIL }}</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-brand-tint-strong" />
                            <span class="leading-relaxed text-white/80">{{ \App\Data\CorporateProfile::ADDRESS }}</span>
                        </li>
                    </ul>
                    <a href="{{ route('book-assessment') }}" data-quick-booking class="mt-6 inline-flex h-12 items-center rounded-lg bg-white px-6 text-base font-semibold text-brand-primary transition-colors hover:bg-brand-tint-strong">
                        Book a free assessment
                    </a>
                </div>
            </div>

            <div class="footer-bottom mt-16 flex flex-col gap-3 border-t border-white/10 py-6 text-sm text-white/80 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ \App\Data\CorporateProfile::ENTITY_NAME }}</p>
                <a href="{{ route('privacy-policy') }}" class="underline-offset-4 transition-colors hover:text-white hover:underline">Privacy policy</a>
            </div>
        </div>
    </footer>

    {{-- Mobile bottom bar: call, WhatsApp, book. Hidden from lg up, where the header button shows. --}}
    <nav aria-label="Quick contact" class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-rule bg-white text-sm font-semibold lg:hidden">
        <a href="tel:+67575388212" class="flex items-center justify-center gap-2 py-3.5 text-brand-primary">
            <x-icon name="phone" class="h-4 w-4" />
            Call
        </a>
        <a href="https://wa.me/67575388212" class="flex items-center justify-center gap-2 border-x border-rule py-3.5 text-brand-primary">
            <x-icon name="message-circle" class="h-4 w-4" />
            WhatsApp
        </a>
        <a href="{{ route('book-assessment') }}" data-quick-booking class="flex items-center justify-center bg-brand-primary py-3.5 text-white">
            Book
        </a>
    </nav>

    {{--
        Quick booking popup. Links marked data-quick-booking open it; they still
        point at /book-assessment, which loads normally without JavaScript or
        when opened in a new tab. Not rendered on the booking page itself.
    --}}
    @unless(request()->routeIs('book-assessment', 'admin.*'))
        <dialog
            id="quick-booking"
            x-data
            @click.window="
                const link = $event.target.closest('a[data-quick-booking]');
                if (! link || $event.defaultPrevented || $event.button !== 0 || $event.metaKey || $event.ctrlKey || $event.shiftKey || $event.altKey) return;
                $event.preventDefault();
                $el.showModal();
                $nextTick(() => document.getElementById('quick-full-name')?.focus());
            "
            @click="if ($event.target === $el) $el.close()"
            aria-labelledby="quick-booking-title"
            class="quick-booking m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-rule bg-white p-0 text-ink"
        >
            <div class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <h2 id="quick-booking-title" class="type-h3">Book a free assessment</h2>
                    <button
                        type="button"
                        @click="$el.closest('dialog').close()"
                        aria-label="Close"
                        class="-mt-1 -mr-2 rounded-lg p-2 text-slate-600 hover:text-brand-primary-dark cursor-pointer"
                    >
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>
                <p class="mt-2 text-sm text-slate-600">Leave your name and number and we'll call you back.</p>

                <div class="mt-6">
                    <livewire:quick-booking />
                </div>

                <p class="mt-6 border-t border-rule pt-4 text-sm text-slate-600">
                    Prefer to tell us more first? <a href="{{ route('book-assessment') }}" class="font-semibold text-brand-primary underline underline-offset-2 hover:text-brand-primary-dark">Use the full booking form</a>
                </p>
            </div>
        </dialog>
    @endunless

    @livewireScripts
</body>
</html>
