<x-layouts.app
    title="About DAS KAPITAL LIMITED | Port Moresby Cloud Accounting & Advisory"
    description="Learn about DAS KAPITAL LIMITED (Kapital PNG), our mission, vision, Port Moresby accounting governance, and 5-step cloud transition process for PNG SMEs."
    :canonical="route('about')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => route('about')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <x-page-header
                title="Qualified Port Moresby Accounting. Built for the Cloud Era."
                intro="DAS KAPITAL LIMITED is a trusted Port Moresby-based consulting firm with a long-standing track record in accounting, bookkeeping, finance, and business advisory services across Papua New Guinea."
                :crumbs="[['label' => 'About']]"
            />

            <div class="mt-10 space-y-4 text-base leading-relaxed text-slate-700">
                <p>We were established to meet a specific and growing need: Papua New Guinean small and medium enterprises (SMEs) increasingly run their businesses on cloud platforms such as Xero, yet very few local providers offer bookkeeping and financial analysis built specifically around these tools.</p>
                <p>Under our Kapital PNG cloud bookkeeping and AI-aided analytics practice, we combine qualified accounting expertise with modern cloud technology to give business owners real-time visibility over their numbers, wherever they are.</p>
            </div>

            <h2 class="mt-14 font-serif text-2xl font-medium">Our Mission</h2>
            <p class="mt-4 text-base leading-relaxed text-slate-700">{{ \App\Data\CorporateProfile::MISSION }}</p>

            <h2 class="mt-14 font-serif text-2xl font-medium">Our Vision</h2>
            <p class="mt-4 text-base leading-relaxed text-slate-700">{{ \App\Data\CorporateProfile::VISION }}</p>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
