<x-layouts.app
    title="Cloud bookkeeping and Xero services in PNG | Kapital PNG"
    description="Books kept up to date in Xero, with reports in plain language, for businesses in Papua New Guinea. Based in Port Moresby."
    :canonical="route('home')"
>
    @push('structured-data')
        @php
            $localBusinessSchema = [
                '@context' => 'https://schema.org',
                '@type' => ['AccountingService', 'LocalBusiness'],
                'name' => \App\Data\CorporateProfile::BRAND_NAME,
                'legalName' => \App\Data\CorporateProfile::ENTITY_NAME,
                'description' => 'Cloud bookkeeping and AI-aided analytics for businesses in Papua New Guinea.',
                'url' => route('home'),
                'logo' => asset('images/logo-kapital-png.png'),
                'image' => asset('images/logo-kapital-png.png'),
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
                    'name' => 'Our services',
                    'itemListElement' => array_map(fn ($service) => [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => $service['title'],
                            'description' => $service['summary'] ?? $service['tagline'],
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
    <section id="top" class="bg-white pt-12 pb-16 sm:pt-16 sm:pb-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                {{-- Hero Left Copy --}}
                <div class="lg:col-span-6 xl:col-span-7">
                    <h1 class="type-h1">
                        Smarter numbers. Stronger business. Built for Papua New Guinea.
                    </h1>

                    <p class="mt-6 type-lead text-slate-600">
                        We keep your books up to date in Xero and explain your numbers in plain language, so you always know where your business stands.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <a
                            href="{{ route('book-assessment') }}"
                            class="inline-flex items-center rounded-lg bg-brand-navy px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-navy-dark"
                        >
                            Book a free assessment
                        </a>
                        <a href="{{ route('process') }}" class="text-sm font-semibold text-brand-teal-deep underline underline-offset-4 hover:text-brand-navy">See how we work</a>
                    </div>
                </div>

                {{-- Hero visual: the sample ledger as a printed monthly report. Bank lines resolve one by one on load (CSS only, once, under 2 s); reduced motion shows the finished state. --}}
                <figure class="lg:col-span-6 xl:col-span-5">
                    @php
                        $ledger = [
                            ['line' => 'Customer payment', 'amount' => '4,200', 'status' => 'Matched'],
                            ['line' => 'Supplier invoice', 'amount' => '2,150', 'status' => 'Matched'],
                            ['line' => 'Fuel and transport', 'amount' => '860', 'status' => 'Matched'],
                            ['line' => 'Supplier invoice (duplicate)', 'amount' => '2,150', 'status' => 'Flagged'],
                        ];
                    @endphp
                    <div class="report-sheet relative mr-3 mb-3 lg:-rotate-1">
                        {{-- Second sheet: border only, 12px behind. --}}
                        <div class="absolute inset-0 translate-x-3 translate-y-3 border border-rule bg-white" aria-hidden="true"></div>

                        <div class="relative border border-rule bg-white">
                            <div class="flex items-center gap-3 border-b border-rule px-5 py-3">
                                <img src="{{ asset('images/logo-kapital-png.png') }}" alt="" width="378" height="175" class="h-10 w-auto shrink-0" fetchpriority="high">
                                <p class="text-sm text-slate-600">Kapital PNG &middot; Monthly report &middot; Sample</p>
                            </div>

                            <table class="w-full text-left text-[1rem]">
                                <thead>
                                    <tr class="border-b border-rule text-slate-600">
                                        <th scope="col" class="px-5 py-2.5 font-medium">Bank line</th>
                                        <th scope="col" class="px-5 py-2.5 text-right font-medium">Amount</th>
                                        <th scope="col" class="px-5 py-2.5 text-right font-medium">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-rule">
                                    @foreach($ledger as $i => $row)
                                        <tr>
                                            <td class="px-5 py-3 text-ink">{{ $row['line'] }}</td>
                                            <td class="px-5 py-3 text-right whitespace-nowrap text-ink">K&nbsp;{{ $row['amount'] }}</td>
                                            <td class="px-5 py-3 text-right">
                                                <span class="ledger-status" style="--ledger-delay: {{ 0.3 * ($i + 1) }}s">
                                                    <span class="ledger-pending text-slate-600" aria-hidden="true">&hellip;</span>
                                                    <span @class(['ledger-final font-semibold', 'text-brand-teal-deep' => $row['status'] === 'Matched', 'text-variance' => $row['status'] === 'Flagged'])>{{ $row['status'] }}</span>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <p class="ledger-summary border-t border-rule px-5 py-4 text-[1rem] font-medium text-ink" style="--ledger-delay: 1.5s">
                                Cash is up K&nbsp;12,400 on last month. One duplicate invoice is flagged for review.
                            </p>
                        </div>
                    </div>
                    <figcaption class="mt-3 text-xs text-slate-600">Sample figures for illustration only.</figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Trust row: plain text, one line --}}
    <div class="border-y border-rule bg-white">
        <p class="mx-auto flex max-w-7xl flex-wrap gap-x-6 gap-y-1 px-4 py-4 text-sm text-ink sm:px-6 lg:px-8">
            @foreach(['Based in Port Moresby', 'Xero and other cloud platforms', 'Strict confidentiality'] as $item)
                <span>{{ $item }}</span>
            @endforeach
            <span>{{ \App\Support\Copy::mark('[To confirm: Xero partner badge, if Kapital PNG is a Xero partner]') }}</span>
        </p>
    </div>

    {{-- Problem --}}
    <section id="problem" class="bg-page py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="type-h2">Does this sound like your business?</h2>
            <ul class="mt-8 max-w-3xl divide-y divide-rule border-y border-rule text-base text-ink">
                @foreach([
                    'The books are months behind and the receipts keep piling up.',
                    'You don\'t know your real cash position until the bank statement arrives.',
                    'GST and payroll deadlines turn into a last-minute rush.',
                    'You get reports, but no one explains what they mean.',
                ] as $problem)
                    <li class="py-3">{{ $problem }}</li>
                @endforeach
            </ul>
            <p class="mt-6 type-lead text-ink">
                We fix that with books kept current on a cycle that suits you, and reports you can read.
            </p>
        </div>
    </section>

    {{-- Services: editorial grid, sticky heading left, ruled rows right --}}
    <section id="services" class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="lg:col-span-4">
                <h2 class="type-h2 lg:sticky lg:top-28">What we do</h2>
            </div>
            <div class="lg:col-span-8">
                <x-service-rows :services="$services" />
            </div>
        </div>
    </section>

    {{-- How we work: the only numbered list on the site --}}
    <section id="process" class="bg-brand-navy py-16 text-white sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="type-h2 text-white">How we work with you</h2>
            {{-- Timeline from lg: numerals on one thin teal line. Below lg: a vertical list. --}}
            <ol class="relative mt-12 grid grid-cols-1 gap-y-10 lg:grid-cols-5 lg:gap-x-8 lg:before:absolute lg:before:top-6 lg:before:right-[17%] lg:before:left-0 lg:before:h-px lg:before:bg-brand-teal">
                @foreach($howWeWork as $index => $item)
                    <li class="grid grid-cols-[3.5rem_1fr] gap-x-4 lg:block">
                        <span class="relative inline-block bg-brand-navy font-serif text-5xl leading-none font-medium text-brand-teal lg:pr-4">{{ $index + 1 }}</span>
                        <div class="lg:mt-6">
                            <h3 class="type-h3 text-white">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-base text-white/80">{{ $item['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Who we work with: editorial grid --}}
    <section id="industries" class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-28">
                    <h2 class="type-h2">Who we work with</h2>
                    <p class="mt-4 type-lead text-slate-600">
                        Small and medium businesses and organisations across Papua New Guinea that use cloud accounting, or want to.
                    </p>
                </div>
            </div>
            <div class="lg:col-span-8">
                <x-industry-list :sectors="$sectors" />
            </div>
        </div>
    </section>

    {{-- Reports in plain language --}}
    <section id="reports" class="bg-page py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <h2 class="type-h2">Reports in plain language</h2>
                <p class="mt-4 type-lead text-slate-600">
                    Each month you get your key numbers and a short summary of what changed and why, written for owners, not accountants.
                </p>
            </div>
            <figure class="lg:col-span-7">
                <p class="text-sm text-slate-600">Sample summary</p>
                <blockquote class="mt-3 border-l-2 border-brand-teal-deep pl-5 font-serif text-xl leading-relaxed text-ink">
                    &ldquo;Sales were steady this month. Cash is up K&nbsp;12,400, mostly because customers paid faster. Freight costs rose on the last two shipments, so check landed costs before the next order.&rdquo;
                </blockquote>
                <figcaption class="mt-3 text-xs text-slate-600">Sample for illustration only.</figcaption>
            </figure>
        </div>
    </section>

    {{-- Why: editorial grid, text grid right, no boxes --}}
    <section id="why" class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="lg:col-span-4">
                <h2 class="type-h2 lg:sticky lg:top-28">Why businesses choose Kapital PNG</h2>
            </div>
            <div class="grid grid-cols-1 gap-x-10 gap-y-8 md:grid-cols-2 lg:col-span-8">
                @foreach($whyChooseUs as $reason)
                    <div>
                        <h3 class="type-h3">{{ $reason['title'] }}</h3>
                        <p class="mt-2 text-base text-slate-600">{{ $reason['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if($posts->isNotEmpty())
        {{-- Latest insights: cards allowed here --}}
        <section id="insights" class="bg-page py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <h2 class="type-h2">Latest insights</h2>
                    <a href="{{ route('insights.index') }}" class="text-sm font-semibold text-brand-teal-deep underline underline-offset-4 hover:text-brand-navy">All insights</a>
                </div>
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach($posts as $post)
                        <x-insight-card :post="$post" level="h3" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Closing --}}
    <section id="contact" class="bg-brand-navy py-16 text-white sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="max-w-3xl type-h2 text-white">Find out where your books stand</h2>
            <p class="mt-4 type-lead text-white/80">
                Book a free assessment. We'll review your current bookkeeping and tell you what it would take to get it current.
            </p>
            <a href="{{ route('book-assessment') }}" class="mt-8 inline-flex items-center rounded-lg bg-brand-teal px-6 py-3.5 text-sm font-semibold text-brand-navy transition-colors hover:bg-white">
                Book a free assessment
            </a>
            <p class="mt-5 text-base text-white/80">
                Or call <a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="font-semibold text-white underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a>
            </p>
        </div>
    </section>
</x-layouts.app>
