<x-layouts.app
    title="Cloud Accounting, Xero & AI Analytics Services PNG | DAS KAPITAL LIMITED"
    description="Explore DAS KAPITAL LIMITED's four core services for Papua New Guinea SMEs: Cloud Bookkeeping, AI-Aided Financial Analytics, Xero Setup & Migration, and Advisory Support."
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
                title="Cloud Accounting & AI Financial Analytics Suite"
                intro="Purpose-built for Papua New Guinean SMEs using Xero and leading cloud accounting platforms."
                :crumbs="[['label' => 'Services']]"
            />
            <div class="mt-12">
                <x-service-rows :services="$services" level="h2" />
            </div>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
