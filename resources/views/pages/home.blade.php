<x-layouts.app
    title="Cloud bookkeeping and Xero services in PNG | Das Kapital"
    description="Books kept up to date in Xero, with reports in plain language, for businesses in Papua New Guinea. Based in Port Moresby."
    :canonical="route('home')"
>
    @push('structured-data')
        @php
            $localBusinessSchema = [
                '@context' => 'https://schema.org',
                '@type' => ['AccountingService', 'LocalBusiness'],
                'name' => \App\Data\CorporateProfile::ENTITY_NAME,
                'legalName' => \App\Data\CorporateProfile::ENTITY_NAME,
                'description' => 'Cloud bookkeeping and AI-aided analytics for businesses in Papua New Guinea.',
                'url' => route('home'),
                'logo' => asset('images/logo-mark-das-kapital.png'),
                'image' => asset('images/og-das-kapital.png'),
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

    {{-- Hero: navy, copy and trust row left, team photo right with the sample report sheet over its lower-left corner. --}}
    @php
        $teamPhoto = 'images/home/team.webp';
        $teamPhotoSize = is_file(public_path($teamPhoto)) ? getimagesize(public_path($teamPhoto)) : false;
        $ledger = [
            ['line' => 'Customer payment', 'amount' => '4,200', 'status' => 'Matched'],
            ['line' => 'Supplier invoice', 'amount' => '2,150', 'status' => 'Matched'],
            ['line' => 'Fuel and transport', 'amount' => '860', 'status' => 'Matched'],
            ['line' => 'Supplier invoice (duplicate)', 'amount' => '2,150', 'status' => 'Flagged'],
        ];
    @endphp
    <section id="top" class="bg-brand-navy pt-12 pb-16 text-white sm:pt-16 sm:pb-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-8">
                <div class="lg:col-span-7">
                    <h1 class="type-h1 text-white">
                        Smarter numbers. Stronger business. Built for Papua New Guinea.
                    </h1>

                    <p class="mt-6 type-lead text-white/85">
                        We keep your books up to date in Xero and explain your numbers in plain language, so you always know where your business stands.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <a
                            href="{{ route('book-assessment') }}"
                            class="inline-flex h-12 w-full items-center justify-center rounded-lg bg-brand-teal px-6 text-base font-semibold text-brand-navy transition-colors hover:bg-white lg:w-auto"
                        >
                            Book a free assessment
                        </a>
                        <a href="{{ route('process') }}" class="text-sm font-semibold text-white underline underline-offset-4 hover:text-brand-teal">See how we work</a>
                    </div>

                    {{-- Trust row: a teal check per item --}}
                    <ul class="hero-trust mt-10 flex flex-col gap-x-8 gap-y-2 text-sm text-white/80 lg:flex-row lg:flex-wrap">
                        @foreach(['Based in Port Moresby', 'Xero and other cloud platforms', 'Strict confidentiality'] as $item)
                            <li class="trust-item flex items-center gap-2">
                                <x-icon name="check" class="h-4 w-4 shrink-0 text-brand-teal" />
                                {{ $item }}
                            </li>
                        @endforeach
                        <li>{{ \App\Support\Copy::mark('[To confirm: Xero partner badge, if Das Kapital Limited is a Xero partner]') }}</li>
                    </ul>
                </div>

                {{-- Hero visual: team photo, and the sample ledger as a printed monthly report. Bank lines resolve one by one on load (CSS only, once, under 2 s); reduced motion shows the finished state. --}}
                <figure class="hero-visual lg:col-span-5">
                    @if($teamPhotoSize)
                        <img
                            src="{{ asset($teamPhoto) }}"
                            alt="Two professionals reviewing financial reports at a table in a bright office"
                            width="{{ $teamPhotoSize[0] }}"
                            height="{{ $teamPhotoSize[1] }}"
                            fetchpriority="high"
                            decoding="async"
                            class="hero-photo h-[260px] w-full object-cover object-[center_25%] lg:ml-12 lg:h-[440px] lg:w-[calc(100%-3rem)]"
                        >
                    @else
                        <div class="hero-photo h-[260px] w-full bg-brand-navy-dark lg:ml-12 lg:h-[440px] lg:w-[calc(100%-3rem)]" aria-hidden="true"></div>
                    @endif

                    <div class="report-sheet relative mx-4 -mt-16 mb-3 text-ink lg:-mt-44 lg:-ml-6 lg:mr-4 lg:-rotate-[1.5deg] xl:ml-0 xl:mr-16">
                        {{-- Second sheet: border only, 12px behind. --}}
                        <div class="absolute inset-0 translate-x-3 translate-y-3 border border-rule bg-white" aria-hidden="true"></div>

                        <div class="relative border border-rule bg-white">
                            <div class="flex items-center gap-3 border-b border-rule px-3 py-3 sm:px-5">
                                <p class="text-sm text-slate-600"><span class="font-serif text-base font-semibold text-brand-navy">Das Kapital</span> &middot; Monthly report &middot; Sample</p>
                            </div>

                            <table class="w-full text-left text-[1rem]">
                                <thead>
                                    <tr class="border-b border-rule text-slate-600">
                                        <th scope="col" class="px-3 py-2.5 sm:px-5 font-medium">Bank line</th>
                                        <th scope="col" class="px-3 py-2.5 sm:px-5 text-right font-medium">Amount</th>
                                        <th scope="col" class="px-3 py-2.5 sm:px-5 text-right font-medium">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-rule">
                                    @foreach($ledger as $i => $row)
                                        <tr>
                                            <td class="px-3 py-3 sm:px-5 text-ink">{{ $row['line'] }}</td>
                                            <td class="px-3 py-3 sm:px-5 text-right whitespace-nowrap text-ink">K&nbsp;{{ $row['amount'] }}</td>
                                            <td class="px-3 py-3 sm:px-5 text-right">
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
                    <figcaption class="mt-4 text-xs text-white/70">Sample figures for illustration only.</figcaption>
                </figure>
            </div>
        </div>
    </section>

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

    {{-- Photo band: public/images/home/team.webp when supplied, otherwise a navy placeholder. --}}
    @php
        $teamPhoto = 'images/home/team.webp';
        $teamPhotoSize = is_file(public_path($teamPhoto)) ? getimagesize(public_path($teamPhoto)) : false;
    @endphp
    @if($teamPhotoSize)
        <figure class="photo-band h-[420px] w-full overflow-hidden bg-brand-navy">
            <img
                src="{{ asset($teamPhoto) }}"
                alt="Two professionals reviewing financial reports at a table in a bright office"
                width="{{ $teamPhotoSize[0] }}"
                height="{{ $teamPhotoSize[1] }}"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover"
            >
        </figure>
    @else
        <div class="photo-band flex h-[420px] w-full items-center justify-center bg-brand-navy px-4">
            <p class="type-lead text-center text-white">{{ \App\Support\Copy::mark('[To confirm: photo of your team or office]') }}</p>
        </div>
    @endif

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
                <x-industry-tiles :sectors="$sectors" />
            </div>
        </div>
    </section>

    {{-- Reports in plain language --}}
    <section id="reports" class="bg-page py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="lg:col-span-4">
                <h2 class="type-h2">Reports in plain language</h2>
                <p class="mt-4 type-lead text-slate-600">
                    Each month you get your key numbers and a short summary of what changed and why, written for owners, not accountants.
                </p>
            </div>
            @php
                // Six months of sample month-end cash (PGK). December minus November matches the K 12,400 in the summary.
                $cash = ['Jul' => 38200, 'Aug' => 41000, 'Sep' => 39500, 'Oct' => 44100, 'Nov' => 46300, 'Dec' => 58700];
                $chart = ['width' => 340, 'base' => 170, 'top' => 28, 'max' => 60000, 'bar' => 36];
                $slot = $chart['width'] / count($cash);
            @endphp
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:col-span-8">
                {{-- Sample summary as a report card --}}
                <figure class="border border-rule bg-white">
                    <p class="border-b border-rule px-5 py-3 text-sm text-slate-600">Sample summary</p>
                    <blockquote class="px-5 py-5 font-serif text-xl leading-relaxed text-ink">
                        &ldquo;Sales were steady this month. Cash is up K&nbsp;12,400, mostly because customers paid faster. Freight costs rose on the last two shipments, so check landed costs before the next order.&rdquo;
                    </blockquote>
                    <figcaption class="px-5 pb-4 text-xs text-slate-600">Sample for illustration only.</figcaption>
                </figure>

                {{-- Plain SVG bar chart: teal bars, the latest month in navy. --}}
                <figure class="cash-chart">
                    <p class="text-sm text-slate-600">Sample</p>
                    <svg viewBox="0 0 {{ $chart['width'] }} 200" width="{{ $chart['width'] }}" height="200" class="mt-3 h-auto w-full max-w-[340px]" role="img" aria-labelledby="cash-chart-title">
                        <title id="cash-chart-title">Sample month-end cash, July to December: @foreach($cash as $month => $value){{ $month }} K {{ number_format($value) }}{{ $loop->last ? '' : ', ' }}@endforeach</title>
                        <line x1="0" x2="{{ $chart['width'] }}" y1="{{ $chart['base'] }}" y2="{{ $chart['base'] }}" stroke="#E2E8F0" stroke-width="1" />
                        @foreach($cash as $month => $value)
                            @php
                                $height = ($value / $chart['max']) * ($chart['base'] - $chart['top']);
                                $x = $slot * $loop->index + ($slot - $chart['bar']) / 2;
                                $y = $chart['base'] - $height;
                                $w = $chart['bar'];
                                $cx = $x + $w / 2;
                            @endphp
                            <g>
                                <title>{{ $month }}: K {{ number_format($value) }}</title>
                                <path
                                    d="M{{ $x }},{{ $chart['base'] }} V{{ $y + 4 }} Q{{ $x }},{{ $y }} {{ $x + 4 }},{{ $y }} H{{ $x + $w - 4 }} Q{{ $x + $w }},{{ $y }} {{ $x + $w }},{{ $y + 4 }} V{{ $chart['base'] }} Z"
                                    fill="{{ $loop->last ? '#123B5C' : '#22B7A7' }}"
                                />
                                <text x="{{ $cx }}" y="{{ $y - 7 }}" text-anchor="middle" font-size="13" fill="{{ $loop->last ? '#0F2233' : '#475569' }}" @if($loop->last) font-weight="600" @endif>K{{ number_format($value / 1000, 1) }}k</text>
                                <text x="{{ $cx }}" y="{{ $chart['base'] + 20 }}" text-anchor="middle" font-size="13" fill="#475569">{{ $month }}</text>
                            </g>
                        @endforeach
                    </svg>
                </figure>
            </div>
        </div>
    </section>

    {{-- Why: editorial grid, text grid right, no boxes --}}
    <section id="why" class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="lg:col-span-4">
                <h2 class="type-h2 lg:sticky lg:top-28">Why businesses choose Das Kapital Limited</h2>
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
            <a href="{{ route('book-assessment') }}" class="mt-8 inline-flex h-12 items-center rounded-lg bg-brand-teal px-6 text-base font-semibold text-brand-navy transition-colors hover:bg-white">
                Book a free assessment
            </a>
            <p class="mt-5 text-base text-white/80">
                Or call <a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="font-semibold text-white underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a>
            </p>
        </div>
    </section>
</x-layouts.app>
