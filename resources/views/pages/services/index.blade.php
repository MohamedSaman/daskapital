<x-layouts.app
    title="Bookkeeping and accounting services in PNG | Das Kapital"
    description="Cloud bookkeeping, financial analytics, Xero setup and outsourced finance support for businesses in Papua New Guinea."
    :canonical="route('services.index')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => route('services.index')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-page-header
                title="Our services"
                intro="Four services, built around Xero and other cloud accounting platforms. Use one, or combine them."
                :crumbs="[['label' => 'Services']]"
            />
            <div class="mt-12">
                <x-service-rows :services="$services" level="h2" variant="grid" />
            </div>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
