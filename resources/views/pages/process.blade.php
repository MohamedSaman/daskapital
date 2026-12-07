<x-layouts.app
    title="How We Work — 5-Step Cloud Onboarding & Delivery | DAS KAPITAL LIMITED"
    description="See how DAS KAPITAL LIMITED transitions PNG businesses onto Xero cloud bookkeeping and AI-aided financial analytics in five structured steps."
    :canonical="route('process')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'How We Work', 'item' => route('process')],
                ],
            ];
            $howToSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'HowTo',
                'name' => 'How DAS KAPITAL LIMITED Transitions PNG SMEs to Cloud Bookkeeping & AI Analytics',
                'step' => array_map(fn ($step, $idx) => [
                    '@type' => 'HowToStep',
                    'position' => $idx + 1,
                    'name' => $step['title'],
                    'text' => $step['description'],
                ], $howWeWork, array_keys($howWeWork)),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
        <script type="application/ld+json">{!! json_encode($howToSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    @php
        $stepDetails = [
            '01' => ['timeline' => 'Week 1', 'deliverable' => 'Systems audit, chart of accounts review & Xero roadmap'],
            '02' => ['timeline' => 'Weeks 1–2', 'deliverable' => 'Clean opening balances, bank feeds, POS/payroll integration & staff training'],
            '03' => ['timeline' => 'Daily / Weekly / Monthly', 'deliverable' => 'Reconciled ledgers, AP/AR tracking & PNG GST readiness'],
            '04' => ['timeline' => 'Continuous + Month-End', 'deliverable' => 'AI anomaly alerts, KPI dashboard & plain-language owner brief'],
            '05' => ['timeline' => 'Scheduled Reviews', 'deliverable' => 'Executive cashflow walkthroughs, budgeting & wider advisory support'],
        ];
    @endphp

    <section class="border-b border-slate-200 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep">Home</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900">How We Work</span>
            </nav>

            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <h1 class="font-serif text-4xl font-medium tracking-tight sm:text-5xl">
                        Five Structured Steps to Real-Time Financial Clarity
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600">
                        Whether you are moving off spreadsheets or already running Xero, our Port Moresby team follows a predictable, low-disruption onboarding and monthly delivery cycle built for Papua New Guinea SMEs.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <button
                            type="button"
                            onclick="window.openConsultationModal('Step 1: Discovery & Assessment')"
                            class="inline-flex items-center gap-2 rounded-lg bg-brand-navy px-5 py-3 text-sm font-semibold text-white hover:bg-brand-navy-dark cursor-pointer"
                        >
                            <span>Start Step 01: Discovery</span>
                        </button>
                        <a href="{{ route('ai-studio') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-800 hover:bg-slate-50">
                            <span>Open Solution Builder</span>
                        </a>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-rule lg:col-span-5">
                    <x-picture
                        webp="images/about-advisory.webp"
                        fallback="images/about-advisory.jpg"
                        alt="Port Moresby accounting specialists onboarding a business onto cloud software"
                        width="1200"
                        height="800"
                        :priority="true"
                        class="h-64 w-full object-cover"
                    />
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-5">
                @foreach($howWeWork as $step)
                    @php $meta = $stepDetails[$step['step']] ?? ['timeline' => 'Scheduled', 'deliverable' => $step['description']]; @endphp
                    <div class="grid grid-cols-1 gap-6 rounded-2xl border border-rule bg-white p-6 md:grid-cols-12 md:items-center sm:p-8">
                        <div class="flex items-center gap-4 md:col-span-4">
                            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-navy font-serif text-lg font-semibold text-white">
                                {{ $step['step'] }}
                            </span>
                            <div>
                                <h2 class="font-serif text-xl font-semibold">{{ $step['title'] }}</h2>
                            </div>
                        </div>

                        <p class="text-sm leading-relaxed text-slate-600 md:col-span-4">
                            {{ $step['description'] }}
                        </p>

                        <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-4 text-xs md:col-span-4">
                            <span class="block font-semibold text-brand-navy">Key Output</span>
                            <span class="mt-1 block text-slate-600">{{ $meta['deliverable'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Standards & Governance Strip --}}
            <div class="mt-16">
                <h2 class="font-serif text-2xl font-medium sm:text-3xl">Built on Confidentiality, Accuracy &amp; Local Trust</h2>
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach(array_slice($whyChooseUs, 0, 3) as $pillar)
                        <div class="rounded-2xl border border-rule bg-white p-6">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-navy/10 text-brand-navy">
                                <x-icon :name="$pillar['icon']" class="h-5 w-5" />
                            </div>
                            <h3 class="mt-4 font-serif text-lg font-semibold">{{ $pillar['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $pillar['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
