<x-layouts.app
    title="Insights on Xero, GST and bookkeeping | Das Kapital"
    description="Practical articles on Xero, GST, payroll and cash flow for businesses in Papua New Guinea."
    :canonical="route('insights.index')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => route('insights.index')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-page-header
                title="Insights"
                intro="Practical articles on Xero, GST, payroll and cash flow for businesses in Papua New Guinea."
                :crumbs="[['label' => 'Insights']]"
            />

            @if($posts->isEmpty())
                <p class="mt-12 border-y border-rule py-8 text-base text-slate-600">No articles yet.</p>
            @else
                <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($posts as $post)
                        <x-insight-card :post="$post" level="h2" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
