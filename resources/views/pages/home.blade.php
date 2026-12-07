<x-layouts.app
    title="DAS KAPITAL LIMITED | Kapital PNG — Cloud Bookkeeping & AI-Aided Financial Analytics"
    description="Port Moresby-based Xero cloud bookkeeping, AI-aided financial analytics, cloud accounting migration, and SME advisory services across Papua New Guinea."
    :canonical="route('home')"
>
    @push('structured-data')
        @php
            $localBusinessSchema = [
                '@context' => 'https://schema.org',
                '@type' => ['AccountingService', 'LocalBusiness'],
                'name' => \App\Data\CorporateProfile::ENTITY_NAME,
                'alternateName' => \App\Data\CorporateProfile::BRAND_NAME,
                'description' => 'Port Moresby-based cloud bookkeeping (Xero) and AI-aided financial analytics consulting firm serving SMEs and organisations across Papua New Guinea.',
                'url' => route('home'),
                'logo' => asset('images/logo-das-kapital.png'),
                'image' => asset('images/hero-dashboard.jpg'),
                'telephone' => \App\Data\CorporateProfile::PHONE,
                'email' => \App\Data\CorporateProfile::EMAIL,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'P.O. Box 414, Vision City, Waigani',
                    'addressLocality' => 'Port Moresby',
                    'addressRegion' => 'National Capital District',
                    'addressCountry' => 'PG',
                ],
                'areaServed' => [
                    ['@type' => 'Country', 'name' => 'Papua New Guinea'],
                    ['@type' => 'City', 'name' => 'Port Moresby'],
                ],
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => 'Cloud Accounting & AI Analytics Services',
                    'itemListElement' => array_map(fn ($service) => [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => $service['title'],
                            'description' => $service['tagline'],
                            'url' => route('services.show', $service['slug']),
                        ],
                    ], $services),
                ],
            ];

            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['a'],
                    ],
                ], $faqs),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($localBusinessSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- ------------------------------------------------------------------ --}}
    {{-- HERO SECTION WITH ATMOSPHERIC ARCHITECTURAL BACKGROUND IMAGE       --}}
    {{-- ------------------------------------------------------------------ --}}
    <section id="top" class="relative overflow-hidden pt-12 pb-20 sm:pt-16 sm:pb-24">
        <div class="pointer-events-none absolute inset-0">
            <x-picture
                webp="images/hero-architecture.webp"
                fallback="images/hero-architecture.jpg"
                alt="Modern corporate architecture and financial district"
                width="1600"
                height="1067"
                :lazy="false"
                class="h-full w-full object-cover object-center opacity-20 dark:opacity-15"
            />
            <div class="absolute inset-0 bg-gradient-to-b from-[#F8FAFC]/85 via-[#F8FAFC]/90 to-[#F8FAFC] dark:from-zinc-950/85 dark:via-zinc-950/90 dark:to-zinc-950"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                {{-- Hero Left Copy --}}
                <div class="lg:col-span-7">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-brand-navy/15 bg-brand-navy/5 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-brand-navy dark:border-teal-400/25 dark:bg-teal-400/10 dark:text-teal-300">
                        <x-icon name="sparkles" class="h-3.5 w-3.5 text-brand-teal" />
                        <span>{{ \App\Data\CorporateProfile::SUB_TAGLINE }}</span>
                    </div>

                    <h1 class="font-serif text-4xl font-semibold tracking-tight sm:text-5xl lg:text-[3.35rem] lg:leading-[1.12]">
                        Smarter Numbers. Stronger Business.
                        <span class="text-brand-teal-deep dark:text-teal-400">Built for Papua New Guinea.</span>
                    </h1>

                    <p class="mt-6 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg dark:text-zinc-400">
                        <strong class="text-slate-900 dark:text-white">DAS KAPITAL LIMITED</strong> pairs qualified Port Moresby accounting
                        expertise with <strong class="text-slate-900 dark:text-white">Xero</strong> cloud technology and
                        <strong class="text-slate-900 dark:text-white">AI-aided financial analytics</strong>&mdash;giving PNG small and medium
                        enterprises real-time visibility over their numbers, wherever they are.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <button
                            type="button"
                            onclick="window.openConsultationModal('Bookkeeping & Xero Discovery Assessment')"
                            class="inline-flex items-center gap-2 rounded-lg bg-brand-navy px-6 py-3.5 text-sm font-semibold text-white shadow-md transition-all hover:bg-brand-navy-dark cursor-pointer dark:bg-teal-400 dark:text-zinc-950 dark:hover:bg-teal-300"
                        >
                            <span>Book a Discovery Assessment</span>
                            <x-icon name="chevron-right" class="h-4 w-4" />
                        </button>

                        <a
                            href="#configurator"
                            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-6 py-3.5 text-sm font-medium text-slate-800 transition-colors hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:border-zinc-600"
                        >
                            <x-icon name="cpu" class="h-4 w-4 text-brand-teal" />
                            <span>Preview AI Analytics Output</span>
                        </a>
                    </div>

                    {{-- Core Trust Highlights --}}
                    <div class="mt-10 grid grid-cols-3 gap-4 border-t border-slate-200 pt-7 sm:gap-6 dark:border-zinc-800">
                        <div>
                            <div class="text-lg font-semibold text-brand-navy sm:text-2xl dark:text-sky-300">
                                Xero Cloud
                            </div>
                            <div class="mt-0.5 text-xs text-slate-600 sm:text-sm dark:text-zinc-400">
                                Specialist Setup &amp; Books
                            </div>
                        </div>
                        <div>
                            <div class="text-lg font-semibold text-brand-teal-deep dark:text-brand-teal sm:text-2xl">
                                AI-Aided
                            </div>
                            <div class="mt-0.5 text-xs text-slate-600 sm:text-sm dark:text-zinc-400">
                                Plain-Language Insights
                            </div>
                        </div>
                        <div>
                            <div class="text-lg font-semibold sm:text-2xl">
                                Port Moresby
                            </div>
                            <div class="mt-0.5 text-xs text-slate-600 sm:text-sm dark:text-zinc-400">
                                Local Advisory &amp; GST Support
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hero Right Live Xero + AI Snapshot Card (LCP Candidate Image) --}}
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <div class="relative h-36 w-full overflow-hidden">
                            <x-picture
                                webp="images/hero-dashboard.webp"
                                fallback="images/hero-dashboard.jpg"
                                alt="Real-time financial analytics and cloud bookkeeping dashboard"
                                width="1000"
                                height="667"
                                :priority="true"
                                class="h-full w-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/90 via-brand-navy/45 to-transparent"></div>
                            <div class="absolute bottom-3 left-5 right-5 flex items-end justify-between text-white">
                                <div>
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-teal-300">
                                        Kapital PNG &middot; Live Cloud Feed
                                    </span>
                                    <h2 class="font-serif text-lg font-medium leading-tight">
                                        Xero + AI Management Pulse
                                    </h2>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-400/20 px-2.5 py-1 text-[11px] font-semibold text-teal-200 backdrop-blur-sm">
                                    <span class="h-1.5 w-1.5 rounded-full bg-teal-300"></span>
                                    Synced
                                </span>
                            </div>
                        </div>

                        <div class="p-6 sm:p-7">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-900/60">
                                    <span class="text-xs text-slate-600 dark:text-zinc-400">Operating Cash (PGK)</span>
                                    <div class="mt-1 text-lg font-semibold">K 418,920</div>
                                    <span class="text-[11px] font-medium text-emerald-600 dark:text-emerald-400">
                                        +12.4% vs prior 30d
                                    </span>
                                </div>
                                <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-900/60">
                                    <span class="text-xs text-slate-600 dark:text-zinc-400">GST &amp; Statutory Status</span>
                                    <div class="mt-1 text-lg font-semibold text-brand-teal-deep dark:text-brand-teal">Reconciled</div>
                                    <span class="text-[11px] text-slate-600 dark:text-zinc-400">Zero uncoded bank lines</span>
                                </div>
                            </div>

                            <div class="mt-4 rounded-xl border border-brand-teal/30 bg-brand-teal/5 p-4 dark:border-teal-400/25 dark:bg-teal-950/20">
                                <div class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-brand-navy dark:text-teal-300">
                                    <x-icon name="sparkles" class="h-3.5 w-3.5 text-brand-teal" />
                                    <span>AI Plain-Language Summary</span>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-zinc-400">
                                    &ldquo;Gross margin held steady at 34.8%. Two supplier invoices totaling
                                    <strong class="text-slate-900 dark:text-white">K 14,200</strong> were flagged as duplicate entries and paused prior
                                    to payment run. 90-day cash runway remains strong.&rdquo;
                                </p>
                            </div>

                            <div class="mt-5 space-y-2 text-xs">
                                @foreach([
                                    'Automated bank feed reconciliations in Xero',
                                    'Anomaly & variance detection before month-end',
                                    'Backed by DAS KAPITAL LIMITED advisory team',
                                ] as $point)
                                    <div class="flex items-center gap-2">
                                        <x-icon name="check-circle-2" class="h-4 w-4 shrink-0 text-brand-teal" />
                                        <span class="text-slate-600 dark:text-zinc-400">{{ $point }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <button
                                type="button"
                                onclick="window.openNativeModal('profile-dialog')"
                                class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl border border-brand-navy/20 bg-brand-navy/5 py-3 text-xs font-semibold uppercase tracking-wider text-brand-navy transition-colors hover:bg-brand-navy/10 cursor-pointer dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-zinc-100 dark:hover:bg-zinc-800"
                            >
                                <x-icon name="file-text" class="h-3.5 w-3.5 text-brand-teal" />
                                <span>Read Full Business Profile</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- ABOUT DAS KAPITAL LIMITED, MISSION & VISION                        --}}
    {{-- ------------------------------------------------------------------ --}}
    <section id="about" class="border-y border-slate-200 bg-white py-20 dark:border-zinc-800 dark:bg-zinc-900/30">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                        About DAS KAPITAL LIMITED
                    </span>
                    <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                        Closing the cloud bookkeeping &amp; analytics gap for Papua New Guinean SMEs.
                    </h2>

                    <div class="mt-5 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-zinc-400">
                        <p>
                            <strong class="text-slate-900 dark:text-white">DAS KAPITAL LIMITED</strong>
                            is a trusted Port Moresby-based consulting firm with a long-standing track record
                            in accounting, bookkeeping, finance, and business advisory services across Papua New Guinea.
                        </p>
                        <p>
                            We were established to meet a specific and growing need: Papua New Guinean small
                            and medium enterprises (SMEs) increasingly run their businesses on cloud platforms
                            such as <strong class="text-slate-900 dark:text-white">Xero</strong>,
                            yet very few local providers offer bookkeeping and financial analysis built
                            specifically around these tools. DAS KAPITAL LIMITED closes that gap &mdash; combining
                            qualified accounting expertise with cloud technology and AI-aided analytics to
                            give business owners real-time visibility over their numbers, wherever they are.
                        </p>
                        <p>
                            Under the strength, governance, and professional standards of DAS KAPITAL LIMITED,
                            we deliver a modern, tech-forward service while remaining grounded in the same
                            principles of <strong class="text-slate-900 dark:text-white">accuracy, confidentiality, and client-focused advice</strong>
                            that our firm has built its reputation on.
                        </p>
                    </div>

                    <div class="mt-7 overflow-hidden rounded-2xl border border-slate-200/80 dark:border-zinc-800">
                        <div class="relative h-52 w-full sm:h-60">
                            <x-picture
                                webp="images/about-advisory.webp"
                                fallback="images/about-advisory.jpg"
                                alt="DAS KAPITAL LIMITED Port Moresby cloud accounting and advisory collaboration"
                                width="1200"
                                height="800"
                                class="h-full w-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-4 left-5 right-5 flex flex-wrap items-center justify-between gap-2 text-white">
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-widest text-teal-300">
                                        Vision City, Waigani &middot; Port Moresby
                                    </span>
                                    <p class="text-sm font-medium">
                                        Qualified Accounting Governance + Modern Cloud &amp; AI Tooling
                                    </p>
                                </div>
                                <a href="{{ route('about') }}" class="rounded-full bg-white/15 px-3 py-1 text-xs font-medium backdrop-blur-sm hover:bg-white/25 transition-colors">
                                    About Our Firm &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col justify-center gap-6 lg:col-span-5">
                    <div class="rounded-2xl border border-brand-navy/15 bg-brand-navy p-6 text-white sm:p-7 dark:border-zinc-800 dark:bg-zinc-900">
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-300">
                            Our Mission
                        </span>
                        <p class="mt-3 font-serif text-lg leading-relaxed sm:text-xl">
                            &ldquo;{{ \App\Data\CorporateProfile::MISSION }}&rdquo;
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-7 dark:border-zinc-800 dark:bg-zinc-900/90">
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                            Our Vision
                        </span>
                        <p class="mt-3 font-serif text-lg leading-relaxed sm:text-xl">
                            &ldquo;{{ \App\Data\CorporateProfile::VISION }}&rdquo;
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- OUR SERVICES (4 EXACT SERVICE PILLARS — ALL IN SSR HTML FOR SEO)   --}}
    {{-- ------------------------------------------------------------------ --}}
    <section id="services" class="py-20" x-data="{ activeService: '{{ $services[0]['id'] }}' }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                        Our Services
                    </span>
                    <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                        Cloud Accounting &amp; AI Analytics Suite
                    </h2>
                </div>
                <p class="max-w-md text-sm text-slate-600 dark:text-zinc-400">
                    Designed around Xero and other leading cloud accounting platforms for Papua New Guinean enterprises.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Left Service Selector --}}
                <div class="flex flex-col gap-3 lg:col-span-4" role="tablist" aria-label="Core Services">
                    @foreach($services as $service)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeService === '{{ $service['id'] }}').toString()"
                            @click="activeService = '{{ $service['id'] }}'"
                            :class="activeService === '{{ $service['id'] }}'
                                ? 'border-brand-navy bg-brand-navy text-white shadow-md dark:border-teal-400/60 dark:bg-zinc-900 dark:text-zinc-100'
                                : 'border-slate-200 bg-white hover:border-slate-300 dark:border-zinc-800 dark:bg-zinc-900/40 dark:hover:border-zinc-700'"
                            class="flex items-start justify-between gap-3 rounded-xl border p-4 text-left transition-all cursor-pointer"
                        >
                            <div class="flex items-start gap-3">
                                <div
                                    :class="activeService === '{{ $service['id'] }}'
                                        ? 'bg-teal-400/20 text-teal-300'
                                        : 'bg-slate-100 text-brand-navy dark:bg-zinc-800 dark:text-teal-400'"
                                    class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg"
                                >
                                    <x-icon :name="$service['icon']" class="h-4 w-4" />
                                </div>
                                <div>
                                    <span
                                        :class="activeService === '{{ $service['id'] }}' ? 'text-teal-300' : 'text-brand-teal-deep dark:text-brand-teal'"
                                        class="text-[11px] font-semibold tracking-widest"
                                    >
                                        {{ $service['code'] }}
                                    </span>
                                    <h3 class="mt-0.5 text-sm font-semibold leading-snug">
                                        {{ $service['shortTitle'] }}
                                    </h3>
                                </div>
                            </div>
                            <x-icon
                                name="chevron-right"
                                class="mt-1 h-4 w-4 shrink-0 transition-transform"
                                ::class="activeService === '{{ $service['id'] }}' ? 'translate-x-0.5 text-teal-300' : 'opacity-40'"
                            />
                        </button>
                    @endforeach
                </div>

                {{-- Right Active Service Panels (all 4 rendered in SSR HTML for SEO) --}}
                <div class="lg:col-span-8">
                    @foreach($services as $index => $service)
                        <div
                            role="tabpanel"
                            x-show="activeService === '{{ $service['id'] }}'"
                            @if($index > 0) x-cloak @endif
                            class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90"
                        >
                            <div class="relative h-48 w-full overflow-hidden sm:h-56">
                                <x-picture
                                    :webp="ltrim($service['image'], '/')"
                                    :fallback="ltrim($service['fallbackImage'], '/')"
                                    :alt="$service['imageAlt']"
                                    width="1000"
                                    height="667"
                                    class="h-full w-full object-cover transition-transform duration-500 hover:scale-105"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/95 via-brand-navy/45 to-transparent"></div>
                                <div class="absolute bottom-4 left-6 right-6 text-white">
                                    <span class="text-xs font-semibold uppercase tracking-[0.18em] text-teal-300">
                                        {{ $service['badge'] }}
                                    </span>
                                    <h3 class="mt-1 font-serif text-2xl font-medium sm:text-3xl">
                                        {{ $service['title'] }}
                                    </h3>
                                </div>
                            </div>

                            <div class="p-6 sm:p-9">
                                <p class="text-base font-medium text-brand-navy dark:text-sky-300">
                                    {{ $service['tagline'] }}
                                </p>

                                <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                    @foreach($service['highlights'] as $item)
                                        <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-900/60">
                                            <span class="block text-xs text-slate-600 dark:text-zinc-400">{{ $item['label'] }}</span>
                                            <span class="mt-1 block text-sm font-semibold">{{ $item['value'] }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-7">
                                    <h4 class="text-xs font-semibold uppercase tracking-wider opacity-75">
                                        Included Scope &amp; Deliverables
                                    </h4>
                                    <ul class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        @foreach($service['deliverables'] as $deliverable)
                                            <li class="flex items-start gap-2.5 text-sm">
                                                <x-icon name="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brand-teal" />
                                                <span class="text-slate-600 dark:text-zinc-400">{{ $deliverable }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-slate-200/80 pt-6 dark:border-zinc-800">
                                    <a
                                        href="{{ route('services.show', $service['slug']) }}"
                                        class="text-xs font-semibold text-brand-teal-deep underline decoration-brand-teal/50 underline-offset-4 hover:decoration-current dark:hover:text-brand-teal dark:text-teal-300"
                                    >
                                        View Full {{ $service['shortTitle'] }} Page &rarr;
                                    </a>
                                    <button
                                        type="button"
                                        onclick='window.openConsultationModal(@json($service["title"]))'
                                        class="inline-flex items-center gap-2 rounded-lg bg-brand-navy px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-navy-dark cursor-pointer dark:bg-teal-400 dark:text-zinc-950 dark:hover:bg-teal-300"
                                    >
                                        <span>Enquire About This Service</span>
                                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- INTERACTIVE XERO + AI ANALYTICS BLUEPRINT STUDIO (LIVEWIRE)        --}}
    {{-- ------------------------------------------------------------------ --}}
    <livewire:solution-builder />

    {{-- ------------------------------------------------------------------ --}}
    {{-- WHO WE SERVE (7 PNG SECTORS), WHY CHOOSE US & HOW WE WORK          --}}
    {{-- ------------------------------------------------------------------ --}}
    <section id="sectors" class="py-20" x-data="{ activeSector: '{{ $sectors[0]['id'] }}' }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                    Who We Serve
                </span>
                <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                    Supporting Papua New Guinean SMEs &amp; Organisations
                </h2>
                <p class="mt-3 text-sm text-slate-600 sm:text-base dark:text-zinc-400">
                    DAS KAPITAL LIMITED works with organisations across Papua New Guinea that use, or
                    want to move to, cloud accounting systems. Select a sector to inspect key focus areas:
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($sectors as $sector)
                    <button
                        type="button"
                        @click="activeSector = '{{ $sector['id'] }}'"
                        :aria-pressed="(activeSector === '{{ $sector['id'] }}').toString()"
                        :class="activeSector === '{{ $sector['id'] }}'
                            ? 'border-brand-navy bg-brand-navy text-white shadow-md dark:border-teal-400 dark:bg-zinc-900 dark:text-zinc-100'
                            : 'border-slate-200 bg-white hover:border-slate-300 dark:border-zinc-800 dark:bg-zinc-900/40 dark:hover:border-zinc-700'"
                        class="flex flex-col justify-between rounded-xl border p-4 text-left transition-all cursor-pointer"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <x-icon
                                :name="$sector['icon']"
                                class="h-5 w-5"
                                ::class="activeSector === '{{ $sector['id'] }}' ? 'text-teal-300' : 'text-brand-teal'"
                            />
                            <span
                                :class="activeSector === '{{ $sector['id'] }}' ? 'text-teal-200' : 'text-slate-600 dark:text-zinc-400'"
                                class="text-[10px] font-semibold uppercase tracking-wider"
                            >
                                {{ $sector['kpiFocus'] }}
                            </span>
                        </div>
                        <div class="mt-3 text-sm font-semibold leading-snug">{{ $sector['name'] }}</div>
                    </button>
                @endforeach
            </div>

            {{-- Active Sector Highlight Banners (all 7 in SSR HTML for SEO) --}}
            <div class="mt-5">
                @foreach($sectors as $index => $sector)
                    <div
                        x-show="activeSector === '{{ $sector['id'] }}'"
                        @if($index > 0) x-cloak @endif
                        class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90"
                    >
                        <div class="grid grid-cols-1 md:grid-cols-12">
                            <div class="relative h-48 md:h-auto md:col-span-4">
                                <x-picture
                                    :webp="ltrim($sector['image'], '/')"
                                    :fallback="ltrim($sector['fallbackImage'], '/')"
                                    :alt="$sector['name'].' in Papua New Guinea'"
                                    width="900"
                                    height="600"
                                    class="h-full w-full object-cover"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent md:hidden"></div>
                            </div>
                            <div class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center sm:p-7 md:col-span-8">
                                <div>
                                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-teal-deep dark:text-brand-teal">
                                        Sector Focus &middot; {{ $sector['kpiFocus'] }}
                                    </span>
                                    <h3 class="mt-1 font-serif text-xl font-medium">
                                        {{ $sector['name'] }}
                                    </h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600 dark:text-zinc-400">
                                        {{ $sector['description'] }}
                                    </p>
                                    <a
                                        href="{{ route('sectors.show', $sector['slug']) }}"
                                        class="mt-3 inline-block text-xs font-semibold text-brand-teal-deep underline decoration-brand-teal/50 underline-offset-4 hover:decoration-current dark:hover:text-brand-teal dark:text-teal-300"
                                    >
                                        Explore {{ $sector['name'] }} Solutions &rarr;
                                    </a>
                                </div>
                                <button
                                    type="button"
                                    onclick='window.openConsultationModal(@json("Sector Inquiry: ".$sector["name"]))'
                                    class="shrink-0 rounded-lg border border-brand-navy px-4 py-2.5 text-xs font-semibold text-brand-navy transition-colors hover:bg-brand-navy/5 cursor-pointer dark:border-teal-400/40 dark:text-teal-300 dark:hover:bg-teal-400/10"
                                >
                                    Consult For This Sector
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Why Choose DAS KAPITAL LIMITED --}}
            <div class="mt-20">
                <div class="max-w-3xl">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                        Why Choose DAS KAPITAL LIMITED
                    </span>
                    <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                        Local Port Moresby Trust Meets Modern Cloud Intelligence
                    </h2>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($whyChooseUs as $reason)
                        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-navy/10 text-brand-navy dark:bg-teal-400/15 dark:text-teal-300">
                                <x-icon :name="$reason['icon']" class="h-5 w-5" />
                            </div>
                            <h3 class="mt-4 font-serif text-lg font-semibold">
                                {{ $reason['title'] }}
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-zinc-400">
                                {{ $reason['description'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- How We Work — 5-Step Process --}}
            <div id="process" class="mt-20">
                <div class="max-w-3xl">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                        How We Work
                    </span>
                    <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                        Five Structured Steps to Real-Time Financial Clarity
                    </h2>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach($howWeWork as $item)
                        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-brand-teal/15 text-xs font-semibold text-brand-navy dark:text-brand-teal">
                                {{ $item['step'] }}
                            </span>
                            <h3 class="mt-4 font-serif text-base font-semibold">
                                {{ $item['title'] }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-zinc-400">
                                {{ $item['description'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- SEO FAQ Accordion (Native <details>) --}}
            <div class="mt-20">
                <div class="max-w-3xl">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                        Frequently Asked Questions
                    </span>
                    <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                        Cloud Bookkeeping &amp; Xero in Papua New Guinea
                    </h2>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach($faqs as $faq)
                        <details class="group rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-serif text-base font-semibold">
                                <span>{{ $faq['q'] }}</span>
                                <span class="shrink-0 text-brand-teal-deep dark:text-brand-teal transition-transform group-open:rotate-45">+</span>
                            </summary>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-zinc-400">
                                {{ $faq['a'] }}
                            </p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- GET IN TOUCH WITH HARBOUR & SKYLINE BACKGROUND IMAGE               --}}
    {{-- ------------------------------------------------------------------ --}}
    <section id="contact" class="relative overflow-hidden py-20 text-white">
        <div class="pointer-events-none absolute inset-0">
            <x-picture
                webp="images/contact-bg.webp"
                fallback="images/contact-bg.jpg"
                alt="Corporate advisory leadership in Port Moresby"
                width="1600"
                height="1067"
                class="h-full w-full object-cover object-center"
            />
            <div class="absolute inset-0 bg-brand-navy/92 dark:bg-zinc-950/92"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-300">
                        Get In Touch
                    </span>
                    <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight text-white sm:text-4xl">
                        Ready to move your bookkeeping to the cloud and put AI-aided insight behind your numbers?
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-200">
                        Talk to <strong>DAS KAPITAL LIMITED</strong> today. Our Port Moresby team supports
                        SMEs and organisations across Papua New Guinea with Xero onboarding, ongoing cloud
                        bookkeeping, and plain-language financial analytics.
                    </p>

                    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-xl border border-white/15 bg-white/5 p-4">
                            <x-icon name="map-pin" class="h-5 w-5 text-teal-300" />
                            <div class="mt-2.5 text-xs font-semibold uppercase tracking-wider text-teal-200">
                                Office Address
                            </div>
                            <p class="mt-1 text-xs leading-relaxed text-slate-200">
                                {{ \App\Data\CorporateProfile::ADDRESS }}
                            </p>
                        </div>

                        <a
                            href="{{ \App\Data\CorporateProfile::PHONE_URI }}"
                            class="rounded-xl border border-white/15 bg-white/5 p-4 transition-colors hover:bg-white/10"
                        >
                            <x-icon name="phone" class="h-5 w-5 text-teal-300" />
                            <div class="mt-2.5 text-xs font-semibold uppercase tracking-wider text-teal-200">
                                Phone
                            </div>
                            <p class="mt-1 text-sm font-semibold text-white">{{ \App\Data\CorporateProfile::PHONE }}</p>
                            <span class="mt-0.5 block text-[11px] text-slate-300">
                                Port Moresby Advisory Desk
                            </span>
                        </a>

                        <a
                            href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}"
                            class="rounded-xl border border-white/15 bg-white/5 p-4 transition-colors hover:bg-white/10"
                        >
                            <x-icon name="mail" class="h-5 w-5 text-teal-300" />
                            <div class="mt-2.5 text-xs font-semibold uppercase tracking-wider text-teal-200">
                                Email
                            </div>
                            <p class="mt-1 break-all text-xs font-semibold text-white sm:text-sm">
                                {{ \App\Data\CorporateProfile::EMAIL }}
                            </p>
                            <span class="mt-0.5 block text-[11px] text-slate-300">
                                Direct Confidential Inbox
                            </span>
                        </a>
                    </div>
                </div>

                {{-- Right Action Card (Always light surface matching index.tsx) --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-white/15 bg-white p-7 text-slate-900 shadow-xl sm:p-8">
                        <x-dual-brand-logo :forceLight="true" />
                        <h3 class="mt-6 font-serif text-2xl font-medium text-brand-navy">
                            Start Your Cloud Transition
                        </h3>
                        <p class="mt-2 text-sm text-slate-600">
                            Schedule a discovery call with our Port Moresby specialists or review our full
                            corporate business profile document.
                        </p>

                        <div class="mt-6 space-y-3">
                            <button
                                type="button"
                                onclick="window.openConsultationModal('Discovery & Xero Assessment')"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-navy px-5 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-navy-dark cursor-pointer"
                            >
                                <span>Book a Consultation</span>
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </button>

                            <button
                                type="button"
                                onclick="window.openNativeModal('profile-dialog')"
                                class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 bg-slate-50 px-5 py-3.5 text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-100 cursor-pointer"
                            >
                                <x-icon name="file-text" class="h-4 w-4 text-brand-teal" />
                                <span>View Complete Business Profile</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
