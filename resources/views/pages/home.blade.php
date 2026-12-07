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
                'image' => asset('images/logo-das-kapital.png'),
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

        @endphp
        <script type="application/ld+json">{!! json_encode($localBusinessSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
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
                class="h-full w-full object-cover object-center opacity-20"
            />
            <div class="absolute inset-0 bg-gradient-to-b from-[#F8FAFC]/85 via-[#F8FAFC]/90 to-[#F8FAFC]"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                {{-- Hero Left Copy --}}
                <div class="lg:col-span-7">
                    <h1 class="font-serif text-4xl font-semibold tracking-tight sm:text-5xl lg:text-[3.35rem] lg:leading-[1.12]">
                        Smarter Numbers. Stronger Business.
                        Built for Papua New Guinea.
                    </h1>

                    <p class="mt-6 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        <strong class="text-slate-900">DAS KAPITAL LIMITED</strong> pairs qualified Port Moresby accounting
                        expertise with <strong class="text-slate-900">Xero</strong> cloud technology and
                        <strong class="text-slate-900">AI-aided financial analytics</strong>&mdash;giving PNG small and medium
                        enterprises real-time visibility over their numbers, wherever they are.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a
                            href="{{ route('book-assessment') }}"
                            class="inline-flex items-center rounded-lg bg-brand-navy px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-navy-dark"
                        >
                            Book a free assessment
                        </a>
                    </div>
                </div>

                {{-- Hero visual: sample ledger. Bank lines resolve one by one on load (CSS only, once, under 2 s); reduced motion shows the finished state. --}}
                <figure class="lg:col-span-5">
                    <p class="text-sm text-slate-500">Sample report</p>
                    @php
                        $ledger = [
                            ['line' => 'Customer payment', 'amount' => '4,200', 'status' => 'Matched'],
                            ['line' => 'Supplier invoice', 'amount' => '2,150', 'status' => 'Matched'],
                            ['line' => 'Fuel and transport', 'amount' => '860', 'status' => 'Matched'],
                            ['line' => 'Supplier invoice (duplicate)', 'amount' => '2,150', 'status' => 'Flagged'],
                        ];
                    @endphp
                    <table class="mt-3 w-full border-y border-rule bg-white text-left text-sm">
                        <thead>
                            <tr class="border-b border-rule text-slate-500">
                                <th scope="col" class="px-4 py-2.5 font-medium">Bank line</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-medium">Amount</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rule">
                            @foreach($ledger as $i => $row)
                                <tr>
                                    <td class="px-4 py-3 text-slate-800">{{ $row['line'] }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap text-slate-800">K&nbsp;{{ $row['amount'] }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="ledger-status" style="--ledger-delay: {{ 0.3 * ($i + 1) }}s">
                                            <span class="ledger-pending text-slate-400" aria-hidden="true">&hellip;</span>
                                            <span @class(['ledger-final font-semibold', 'text-brand-teal-deep' => $row['status'] === 'Matched', 'text-variance' => $row['status'] === 'Flagged'])>{{ $row['status'] }}</span>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p class="ledger-summary mt-4 text-base font-medium text-slate-900" style="--ledger-delay: 1.5s">
                        Cash is up K&nbsp;12,400 on last month. One duplicate invoice is flagged for review.
                    </p>
                    <figcaption class="mt-2 text-xs text-slate-500">Sample figures for illustration only.</figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Trust row: plain text, one line --}}
    <div class="border-y border-rule bg-white">
        <p class="mx-auto flex max-w-7xl flex-wrap gap-x-6 gap-y-1 px-4 py-4 text-sm text-slate-700 sm:px-6 lg:px-8">
            @foreach(['Xero Cloud', 'AI-Aided', 'Port Moresby'] as $item)
                <span>{{ $item }}</span>
            @endforeach
        </p>
    </div>

    {{-- Services: ruled rows --}}
    <section id="services" class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Cloud Accounting &amp; AI Analytics Suite</h2>
            <div class="mt-10">
                <x-service-rows :services="$services" />
            </div>
        </div>
    </section>

    {{-- How we work: the only numbered list on the site --}}
    <section id="process" class="border-t border-rule py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Five Structured Steps to Real-Time Financial Clarity</h2>
            <ol class="mt-10 grid grid-cols-1 gap-x-8 gap-y-8 sm:grid-cols-2 lg:grid-cols-5">
                @foreach($howWeWork as $index => $item)
                    <li class="border-t border-rule pt-5">
                        <span class="font-serif text-lg font-medium text-brand-navy">{{ $index + 1 }}</span>
                        <h3 class="mt-2 text-base font-semibold">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Who we work with: two-column ruled list --}}
    <section id="industries" class="border-t border-rule py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Supporting Papua New Guinean SMEs &amp; Organisations</h2>
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-slate-600">
                DAS KAPITAL LIMITED works with organisations across Papua New Guinea that use, or want to move to, cloud accounting systems.
            </p>
            <div class="mt-10">
                <x-industry-list :sectors="$sectors" />
            </div>
        </div>
    </section>

    {{-- Why: three-column text grid, no boxes --}}
    <section id="why" class="border-t border-rule py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Local Port Moresby Trust Meets Modern Cloud Intelligence</h2>
            <div class="mt-10 grid grid-cols-1 gap-x-10 gap-y-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($whyChooseUs as $reason)
                    <div>
                        <h3 class="text-base font-semibold">{{ $reason['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $reason['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Closing --}}
    <section id="contact" class="relative overflow-hidden py-16 text-white sm:py-20">
        <div class="pointer-events-none absolute inset-0">
            <x-picture
                webp="images/contact-bg.webp"
                fallback="images/contact-bg.jpg"
                alt=""
                width="1600"
                height="1067"
                class="h-full w-full object-cover object-center"
            />
            <div class="absolute inset-0 bg-brand-navy/92"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="max-w-3xl font-serif text-3xl font-medium tracking-tight text-white sm:text-4xl">
                Ready to move your bookkeeping to the cloud and put AI-aided insight behind your numbers?
            </h2>
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-slate-200">
                Talk to DAS KAPITAL LIMITED today. Our Port Moresby team supports SMEs and organisations across Papua New Guinea with Xero onboarding, ongoing cloud bookkeeping, and plain-language financial analytics.
            </p>
            <a href="{{ route('book-assessment') }}" class="mt-8 inline-flex items-center rounded-lg bg-brand-teal px-6 py-3.5 text-sm font-semibold text-brand-navy transition-colors hover:bg-white">
                Book a free assessment
            </a>
            <p class="mt-5 text-sm text-slate-200">
                <a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="font-semibold text-white underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a>
                &middot; {{ \App\Data\CorporateProfile::ADDRESS }}
            </p>
        </div>
    </section>
</x-layouts.app>
