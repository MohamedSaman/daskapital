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
    <section id="top" class="pt-12 pb-16 sm:pt-16 sm:pb-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                {{-- Hero Left Copy --}}
                <div class="lg:col-span-7">
                    <h1 class="font-serif text-4xl font-semibold tracking-tight sm:text-5xl lg:text-[3.35rem] lg:leading-[1.12]">
                        Smarter numbers. Stronger business. Built for Papua New Guinea.
                    </h1>

                    <p class="mt-6 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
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
            @foreach(['Based in Port Moresby', 'Xero and other cloud platforms', 'Strict confidentiality'] as $item)
                <span>{{ $item }}</span>
            @endforeach
            <span>{{ \App\Support\Copy::mark('[To confirm: Xero partner badge, if Kapital PNG is a Xero partner]') }}</span>
        </p>
    </div>

    {{-- Problem --}}
    <section id="problem" class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Does this sound like your business?</h2>
            <ul class="mt-8 max-w-3xl divide-y divide-rule border-y border-rule text-base text-slate-700">
                @foreach([
                    'The books are months behind and the receipts keep piling up.',
                    'You don\'t know your real cash position until the bank statement arrives.',
                    'GST and payroll deadlines turn into a last-minute rush.',
                    'You get reports, but no one explains what they mean.',
                ] as $problem)
                    <li class="py-3">{{ $problem }}</li>
                @endforeach
            </ul>
            <p class="mt-6 max-w-3xl text-lg leading-relaxed text-slate-900">
                We fix that with books kept current on a cycle that suits you, and reports you can read.
            </p>
        </div>
    </section>

    {{-- Services: ruled rows --}}
    <section id="services" class="border-t border-rule py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">What we do</h2>
            <div class="mt-10">
                <x-service-rows :services="$services" />
            </div>
        </div>
    </section>

    {{-- How we work: the only numbered list on the site --}}
    <section id="process" class="border-t border-rule py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">How we work with you</h2>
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
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Who we work with</h2>
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-slate-600">
                Small and medium businesses and organisations across Papua New Guinea that use cloud accounting, or want to.
            </p>
            <div class="mt-10">
                <x-industry-list :sectors="$sectors" />
            </div>
        </div>
    </section>

    {{-- Reports in plain language --}}
    <section id="reports" class="border-t border-rule py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Reports in plain language</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">
                    Each month you get your key numbers and a short summary of what changed and why, written for owners, not accountants.
                </p>
            </div>
            <figure class="lg:col-span-7">
                <p class="text-sm text-slate-500">Sample summary</p>
                <blockquote class="mt-3 border-l-2 border-brand-teal-deep pl-5 font-serif text-xl leading-relaxed text-slate-900">
                    &ldquo;Sales were steady this month. Cash is up K&nbsp;12,400, mostly because customers paid faster. Freight costs rose on the last two shipments, so check landed costs before the next order.&rdquo;
                </blockquote>
                <figcaption class="mt-3 text-xs text-slate-500">Sample for illustration only.</figcaption>
            </figure>
        </div>
    </section>

    {{-- Why: three-column text grid, no boxes --}}
    <section id="why" class="border-t border-rule py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Why businesses choose Kapital PNG</h2>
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

    @if($posts->isNotEmpty())
        {{-- Latest insights: cards allowed here --}}
        <section id="insights" class="border-t border-rule py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">Latest insights</h2>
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
            <h2 class="max-w-3xl font-serif text-3xl font-medium tracking-tight text-white sm:text-4xl">Find out where your books stand</h2>
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-slate-200">
                Book a free assessment. We'll review your current bookkeeping and tell you what it would take to get it current.
            </p>
            <a href="{{ route('book-assessment') }}" class="mt-8 inline-flex items-center rounded-lg bg-brand-teal px-6 py-3.5 text-sm font-semibold text-brand-navy transition-colors hover:bg-white">
                Book a free assessment
            </a>
            <p class="mt-5 text-sm text-slate-200">
                Or call <a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="font-semibold text-white underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a>
            </p>
        </div>
    </section>
</x-layouts.app>
