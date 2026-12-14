<x-layouts.app
    title="Cloud bookkeeping and Xero services in PNG | Das Kapital"
    description="Books kept up to date on cloud accounting platforms, with reports in plain language, for businesses in Papua New Guinea. Based in Port Moresby."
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

    {{-- Hero: pale tint, copy and trust row left (vertically centred), Port Moresby photo right from the top, one upright report card over the photo's lower-left corner. --}}
    @php
        $heroPhoto = 'images/home/port-moresby-waterfront.webp';
        $heroPhotoSize = is_file(public_path($heroPhoto)) ? getimagesize(public_path($heroPhoto)) : false;
        $ledger = [
            ['line' => 'Customer payment', 'amount' => '4,200', 'status' => 'Matched', 'mobile' => true],
            ['line' => 'Supplier invoice', 'amount' => '2,150', 'status' => 'Matched', 'mobile' => false],
            ['line' => 'Supplier invoice (duplicate)', 'amount' => '2,150', 'status' => 'Flagged', 'mobile' => true],
        ];
    @endphp
    <section id="top" class="bg-brand-tint pt-12 pb-16 sm:pt-16 sm:pb-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-2 lg:gap-x-12 xl:grid-cols-[45fr_55fr]">
                <div class="lg:self-center">
                    <h1 class="type-h1 text-brand-primary lg:text-[2.75rem] xl:text-[3.5rem]">
                        Smarter numbers. Stronger business. Built for Papua New Guinea.
                    </h1>

                    <p class="mt-6 max-w-[34rem] type-lead text-slate-700">
                        We keep your books up to date on cloud accounting platforms and explain your numbers in plain language, so you always know where your business stands.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <a
                            href="{{ route('book-assessment') }}" data-quick-booking
                            class="inline-flex h-12 w-full items-center justify-center rounded-lg bg-brand-primary px-6 text-base font-semibold text-white transition-colors hover:bg-brand-primary-dark lg:w-auto"
                        >
                            Book a free assessment
                        </a>
                        <a href="{{ route('process') }}" class="text-sm font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-primary-dark">See how we work</a>
                    </div>

                    {{-- Trust row: an accent check per item, directly under the buttons --}}
                    <ul class="hero-trust mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-700 lg:gap-x-8">
                        @foreach(['Based in Port Moresby', 'Cloud accounting platforms', 'Strict confidentiality'] as $item)
                            <li class="trust-item flex items-center gap-2">
                                <x-icon name="check" class="h-4 w-4 shrink-0 text-brand-accent" />
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Hero visual. Bank lines resolve one by one on load (CSS only, once, under 2 s); reduced motion shows the finished state.
                     From lg the card is --card-w wide (at most 340px) and hangs left of the photo by the 48px column gap only, so it never covers the copy;
                     its bottom sits 24px below the photo's. --}}
                <figure class="hero-visual relative lg:self-start lg:[--card-w:min(340px,85%)]">
                    {{-- Aerial illustration of Port Moresby (batch 15): the city centre on the left, Ela Beach and the harbour on the right.
                         The slot shows only part of the width, so object-position keeps the towers in frame at each size:
                         25% on mobile and 34% from 1024px (towers about 60% of the width, a strip of beach and water on the right),
                         51% from 1280px (a balanced half-and-half split). --}}
                    @if($heroPhotoSize)
                        <img
                            src="{{ asset($heroPhoto) }}"
                            alt="Illustration of the Port Moresby waterfront, with the city centre beside Ela Beach and the harbour"
                            width="{{ $heroPhotoSize[0] }}"
                            height="{{ $heroPhotoSize[1] }}"
                            fetchpriority="high"
                            decoding="async"
                            class="hero-photo h-[280px] w-full rounded-2xl object-cover object-[25%_30%] lg:object-[34%_50%] xl:object-[51%_50%] lg:h-[520px]"
                        >
                    @else
                        <div class="hero-photo h-[280px] w-full rounded-2xl bg-page lg:h-[520px]" aria-hidden="true"></div>
                    @endif

                    {{-- Compact card: three lines from 640px; below 640px two (the payment and the flagged duplicate) and no Amount column. --}}
                    <div class="report-card relative mx-4 -mt-10 rounded-xl border border-card-rule bg-white text-ink shadow-card lg:absolute lg:top-[calc(520px+24px)] lg:-left-12 lg:mx-0 lg:mt-0 lg:w-[var(--card-w)] lg:-translate-y-full">
                        <div class="border-b border-card-rule px-4 py-1.5">
                            <p class="text-sm text-slate-600"><span class="font-heading text-[15px] font-semibold tracking-tight text-ink">Das Kapital</span> &middot; Monthly report &middot; Sample</p>
                        </div>

                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-card-rule text-[0.75rem] text-slate-600">
                                    <th scope="col" class="px-4 py-1 font-medium">Bank line</th>
                                    <th scope="col" class="hidden px-2 py-1 text-right font-medium sm:table-cell">Amount</th>
                                    <th scope="col" class="px-4 py-1 text-right font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-card-rule">
                                @foreach($ledger as $i => $row)
                                    <tr @class(['ledger-row', 'hidden sm:table-row' => ! $row['mobile']])>
                                        <td class="py-1.5 pr-2 pl-4 leading-snug text-ink">{{ $row['line'] }}</td>
                                        <td class="hidden px-2 py-1.5 text-right whitespace-nowrap text-ink sm:table-cell">K&nbsp;{{ $row['amount'] }}</td>
                                        <td class="py-1.5 pr-4 pl-2 text-right">
                                            <span class="ledger-status" style="--ledger-delay: {{ 0.3 * ($i + 1) }}s">
                                                <span class="ledger-pending justify-self-end text-slate-600" aria-hidden="true">&hellip;</span>
                                                <span @class([
                                                    'ledger-final status-pill inline-flex rounded-full px-2.5 text-sm leading-5 font-semibold',
                                                    'bg-brand-tint-strong text-brand-primary' => $row['status'] === 'Matched',
                                                    'bg-flag-bg text-flag' => $row['status'] === 'Flagged',
                                                ])>{{ $row['status'] }}</span>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <p class="ledger-summary border-t border-card-rule px-4 py-2 text-sm leading-snug font-medium text-ink" style="--ledger-delay: 1.2s">
                            Cash is up K&nbsp;12,400 on last month. One duplicate invoice is flagged for review.
                        </p>
                    </div>
                    <figcaption class="mx-4 mt-3 text-xs text-slate-600 lg:mx-0 lg:mt-9 lg:-ml-12">Sample figures for illustration only.</figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Problem: heading left and lead right on one row, then each problem paired with its fix.
         A real table: the problem is the row header, the fix its cell, so screen readers read them as pairs.
         From md two equal columns with 16px either side of a 1px rule-colour line between them. Below md each pair stacks,
         the header row is visually hidden and the line is dropped; the ARIA roles keep the table semantics. --}}
    @php
        $comparison = [
            ['problem' => 'The books are months behind and the receipts keep piling up.', 'fix' => 'Books reconciled every week or month.'],
            ['problem' => 'You don\'t know your real cash position until the bank statement arrives.', 'fix' => 'Your cash position in the cloud, any time.'],
            ['problem' => 'GST and payroll deadlines turn into a last-minute rush.', 'fix' => 'GST and payroll records ready before the deadline.'],
            ['problem' => 'You get reports, but no one explains what they mean.', 'fix' => 'A plain-language summary with every report.'],
        ];
    @endphp
    <section id="problem" class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-8">
                <h2 class="type-h2">Does this sound like your business?</h2>
                <p class="max-w-xl type-lead text-slate-600">We fix that with books kept current on a cycle that suits you, and reports you can read.</p>
            </div>

            <table role="table" class="comparison mt-10 w-full table-fixed border-collapse text-left text-base max-md:block lg:mt-12">
                <caption class="sr-only">Without us and with Das Kapital</caption>
                <colgroup class="max-md:hidden">
                    <col class="w-1/2">
                    <col class="w-1/2">
                </colgroup>
                <thead role="rowgroup" class="max-md:sr-only">
                    <tr role="row" class="border-b border-rule text-sm">
                        <th scope="col" role="columnheader" class="pr-4 pb-3 font-semibold text-slate-600">Without us</th>
                        <th scope="col" role="columnheader" class="border-l border-rule pb-3 pl-4 font-semibold text-brand-primary">With Das Kapital</th>
                    </tr>
                </thead>
                <tbody role="rowgroup" class="divide-y divide-rule max-md:block">
                    @foreach($comparison as $row)
                        <tr role="row" class="comparison-row max-md:block max-md:py-5">
                            <th scope="row" role="rowheader" class="block font-normal text-slate-600 md:table-cell md:py-5 md:pr-4 md:align-top">{{ $row['problem'] }}</th>
                            <td role="cell" class="mt-2 block md:mt-0 md:table-cell md:border-l md:border-rule md:py-5 md:pl-4 md:align-top">
                                <span class="flex items-start gap-2 text-ink">
                                    <x-icon name="check" class="mt-1 h-5 w-5 shrink-0 text-brand-accent" />
                                    <span>{{ $row['fix'] }}</span>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Services: heading left and lead right on one row, then a 2 x 2 grid with rules between blocks --}}
    <section id="services" class="bg-page py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-8">
                <h2 class="type-h2">What we do</h2>
                <p class="max-w-xl type-lead text-slate-600">Four services, built around cloud accounting platforms. Use one, or combine them.</p>
            </div>
            <div class="mt-10 lg:mt-12">
                <x-service-rows :services="$services" variant="grid" />
            </div>
        </div>
    </section>

    {{-- How we work: the only numbered list on the site --}}
    <section id="process" class="bg-brand-primary py-16 text-white sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <h2 class="type-h2 text-white">How we work with you</h2>
            {{-- Timeline from lg: numerals on one thin tint-strong line. Below lg: a vertical list. --}}
            <ol class="relative mt-12 grid grid-cols-1 gap-y-10 lg:grid-cols-5 lg:gap-x-8 lg:before:absolute lg:before:top-6 lg:before:right-[17%] lg:before:left-0 lg:before:h-px lg:before:bg-brand-tint-strong">
                @foreach($howWeWork as $index => $item)
                    <li class="grid grid-cols-[3.5rem_1fr] gap-x-4 lg:block">
                        <span class="relative inline-block bg-brand-primary font-heading text-5xl leading-none font-semibold text-brand-tint-strong lg:pr-4">{{ $index + 1 }}</span>
                        <div class="lg:mt-6">
                            {{-- Titles wrap only between words: no auto hyphens, and a hyphenated word stays on one line. --}}
                            <h3 class="type-h3 hyphens-none text-white">{!! preg_replace('/(\S+-\S+)/', '<span class="whitespace-nowrap">$1</span>', e($item['title'])) !!}</h3>
                            <p class="mt-2 text-base text-white">{{ $item['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Who we work with: editorial grid --}}
    <section id="industries" class="bg-page py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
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
    <section id="reports" class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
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
                    <blockquote class="px-5 py-5 text-xl leading-relaxed text-ink">
                        &ldquo;Sales were steady this month. Cash is up K&nbsp;12,400, mostly because customers paid faster. Freight costs rose on the last two shipments, so check landed costs before the next order.&rdquo;
                    </blockquote>
                    <figcaption class="px-5 pb-4 text-xs text-slate-600">Sample for illustration only.</figcaption>
                </figure>

                {{-- Plain SVG bar chart: accent bars, the latest month in primary-dark. --}}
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
                                    fill="{{ $loop->last ? '#075985' : '#0284C7' }}"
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
    <section id="why" class="bg-page py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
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
        <section id="insights" class="bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <h2 class="type-h2">Latest insights</h2>
                    <a href="{{ route('insights.index') }}" class="text-sm font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-primary-dark">All insights</a>
                </div>
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach($posts as $post)
                        <x-insight-card :post="$post" level="h3" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Closing: light tint, primary heading, slate-700 text, primary button. The footer below stays dark. --}}
    <section id="contact" class="bg-brand-tint py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <h2 class="max-w-3xl type-h2 text-brand-primary">Find out where your books stand</h2>
            <p class="mt-4 type-lead text-slate-700">
                Book a free assessment. We'll review your current bookkeeping and tell you what it would take to get it current.
            </p>
            <a href="{{ route('book-assessment') }}" data-quick-booking class="mt-8 inline-flex h-12 items-center rounded-lg bg-brand-primary px-6 text-base font-semibold text-white transition-colors hover:bg-brand-primary-dark">
                Book a free assessment
            </a>
            <p class="mt-5 text-base text-slate-700">
                Or call <a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-primary-dark">{{ \App\Data\CorporateProfile::PHONE }}</a>
            </p>
        </div>
    </section>
</x-layouts.app>
