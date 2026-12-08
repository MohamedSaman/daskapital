<x-layouts.app
    title="Accounting for PNG industries | Das Kapital"
    description="Bookkeeping and reporting for retail, import and export, hospitality, NGOs, agriculture, professional firms and start-ups in PNG."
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
        intro="Every industry has its own bookkeeping problems. Here is what we focus on for each."
        :crumbs="[['label' => 'Industries']]"
    />

    <section id="industries" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <x-industry-tiles :sectors="$sectors" :withFocus="true" />
        </div>
    </section>

    <x-closing-cta tone="page" />
</x-layouts.app>
