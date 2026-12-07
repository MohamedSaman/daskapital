<x-layouts.app
    title="AI Studio — Interactive Xero & Financial Analytics Builder | DAS KAPITAL LIMITED"
    description="Configure your Xero bookkeeping cadence, transaction volume, and AI-aided financial analytics depth. Preview live plain-language executive insights for PNG SMEs."
    :canonical="route('ai-studio')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'AI Studio', 'item' => route('ai-studio')],
                ],
            ];
            $serviceSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => 'AI-Aided Financial Analytics Studio',
                'description' => 'Interactive Xero cloud bookkeeping and AI-aided financial analytics configuration for Papua New Guinea SMEs.',
                'provider' => [
                    '@type' => 'AccountingService',
                    'name' => \App\Data\CorporateProfile::ENTITY_NAME,
                ],
                'areaServed' => 'Papua New Guinea',
                'url' => route('ai-studio'),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
        <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- Top Executive Intro Banner --}}
    <section class="relative overflow-hidden py-14 sm:py-16">
        <div class="pointer-events-none absolute inset-0">
            <x-picture
                webp="images/hero-architecture.webp"
                fallback="images/hero-architecture.jpg"
                alt="AI financial analytics studio background"
                width="1600"
                height="1067"
                :priority="true"
                class="h-full w-full object-cover opacity-15 dark:opacity-10"
            />
            <div class="absolute inset-0 bg-gradient-to-b from-[#F8FAFC]/85 via-[#F8FAFC]/90 to-[#F8FAFC] dark:from-zinc-950/85 dark:via-zinc-950/90 dark:to-zinc-950"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500 dark:text-zinc-400">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal">Home</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900 dark:text-white">AI Studio</span>
            </nav>

            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-navy/15 bg-brand-navy/5 px-3.5 py-1.5 text-xs font-semibold text-brand-navy dark:border-teal-400/25 dark:bg-teal-400/10 dark:text-teal-300">
                        <x-icon name="cpu" class="h-3.5 w-3.5 text-brand-teal" />
                        <span>XERO CLOUD + AI-AIDED FINANCIAL ANALYTICS</span>
                    </span>
                    <h1 class="mt-4 font-serif text-4xl font-medium tracking-tight sm:text-5xl">
                        Kapital PNG AI Analytics &amp; Solution Studio
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 dark:text-zinc-400">
                        Build your tailored bookkeeping and reporting cadence below. Combine qualified Port Moresby ledger accuracy with automated anomaly detection, 90-day cash forecasting, and plain-language owner summaries.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4 lg:col-span-5">
                    <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <x-icon name="sparkles" class="h-5 w-5 text-brand-teal" />
                        <div class="mt-3 font-serif text-lg font-semibold">Anomaly Alerts</div>
                        <p class="mt-1 text-xs text-slate-600 dark:text-zinc-400">Flags duplicate bills &amp; cost spikes before payment runs.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <x-icon name="trending-up" class="h-5 w-5 text-brand-teal" />
                        <div class="mt-3 font-serif text-lg font-semibold">90-Day Cash Runway</div>
                        <p class="mt-1 text-xs text-slate-600 dark:text-zinc-400">Forward-looking PGK &amp; multi-currency liquidity tracking.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Livewire Solution Builder --}}
    <livewire:solution-builder />

    {{-- Sample Plain-Language AI Outputs Across PNG Sectors --}}
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">Real-World Output Examples</span>
                <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                    What Owners Receive Instead of Dense Spreadsheets
                </h2>
                <p class="mt-3 text-sm text-slate-600 sm:text-base dark:text-zinc-400">
                    Every AI-generated brief is grounded in reconciled Xero data and reviewed by our Port Moresby accounting specialists.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-teal-deep dark:text-brand-teal">Retail &amp; Trade Brief</span>
                    <h3 class="mt-2 font-serif text-xl font-medium">Gross Margin &amp; Stock Watch</h3>
                    <p class="mt-3 rounded-xl border border-slate-200/80 bg-slate-50 p-4 text-xs italic leading-relaxed text-slate-700 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-300">
                        &ldquo;Waigani outlet margin improved 2.1% after supplier rebate reconciliation. Slow-moving inventory above 60 days currently ties up K 42,800 in working capital.&rdquo;
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-teal-deep dark:text-brand-teal">Import &amp; Export Brief</span>
                    <h3 class="mt-2 font-serif text-xl font-medium">Landed Cost &amp; FX Variance</h3>
                    <p class="mt-3 rounded-xl border border-slate-200/80 bg-slate-50 p-4 text-xs italic leading-relaxed text-slate-700 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-300">
                        &ldquo;Customs &amp; wharfage fees on Shipment #408 ran 14.2% above 6-month baseline. USD payable exposure over the next 45 days totals $38,500.&rdquo;
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-teal-deep dark:text-brand-teal">NGO &amp; Grant Brief</span>
                    <h3 class="mt-2 font-serif text-xl font-medium">Donor Acquittal &amp; Burn Rate</h3>
                    <p class="mt-3 rounded-xl border border-slate-200/80 bg-slate-50 p-4 text-xs italic leading-relaxed text-slate-700 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-300">
                        &ldquo;Program B is 64% expended at month 8 of 12—tracking 4% under budget. All supporting tax invoices are attached in Xero for donor acquittal.&rdquo;
                    </p>
                </div>
            </div>

            <div class="mt-10 rounded-2xl border border-brand-navy/15 bg-brand-navy p-8 text-white sm:flex sm:items-center sm:justify-between dark:border-zinc-800 dark:bg-zinc-900">
                <div>
                    <h3 class="font-serif text-2xl font-medium">Want to see this running on your own numbers?</h3>
                    <p class="mt-1.5 text-sm text-slate-200 dark:text-zinc-400">Book a confidential Port Moresby discovery review with DAS KAPITAL LIMITED.</p>
                </div>
                <button
                    type="button"
                    onclick="window.openConsultationModal('AI Financial Analytics Demo & Assessment')"
                    class="mt-5 inline-flex shrink-0 items-center gap-2 rounded-xl bg-brand-teal px-6 py-3 text-sm font-semibold text-brand-navy transition-colors hover:brightness-110 sm:mt-0 cursor-pointer"
                >
                    <span>Book AI Analytics Demo</span>
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </button>
            </div>
        </div>
    </section>
</x-layouts.app>
