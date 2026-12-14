<x-layouts.app
    title="Accounting for PNG industries | Das Kapital"
    description="Bookkeeping and reporting for retail, import and export, construction, mining suppliers, professional services firms, hospitality, NGOs and agriculture in PNG."
    :canonical="route('sectors.index')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Industries', 'item' => route('sectors.index')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <x-page-header
        title="Industries we work with"
        intro="Every industry has its own bookkeeping problems. Here is what we focus on for each. Our AI-aided tools handle the routine data work, and our experienced team reviews every set of books, so you get accurate records and clear advice you can act on."
        :crumbs="[['label' => 'Industries']]"
    />

    <section id="industries" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <x-industry-tiles :sectors="$sectors" :withFocus="true" />
        </div>
    </section>

    {{-- Start-ups are no longer an industry: a block for any business setting up or moving off manual books --}}
    <section id="starting-out" class="bg-page py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <h2 class="max-w-3xl type-h2">Starting a business or moving off manual books?</h2>
            <p class="mt-4 type-lead text-slate-600">Whatever your industry, we can help you set up properly from the start: registering your records, choosing the right accounting system, and moving from paper or spreadsheets to clean digital books.</p>
        </div>
    </section>

    <x-closing-cta heading="Not sure where you fit?" text="Book a free assessment and we will tell you what your business needs." />
</x-layouts.app>
