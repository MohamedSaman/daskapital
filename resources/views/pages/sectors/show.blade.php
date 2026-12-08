<x-layouts.app
    :title="$sector['seoTitle']"
    :description="$sector['seoDescription']"
    :canonical="route('sectors.show', $sector['slug'])"
    :ogImage="$sector['fallbackImage']"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Industries', 'item' => route('sectors.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $sector['name'], 'item' => route('sectors.show', $sector['slug'])],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <x-page-header
        :title="'Bookkeeping for '.\App\Data\CorporateProfile::inSentence($sector['name'])"
        :crumbs="[['label' => 'Industries', 'url' => route('sectors.index')], ['label' => $sector['name']]]"
        :photo="ltrim($sector['image'], '/')"
        :photoFallback="ltrim($sector['fallbackImage'], '/')"
        :photoAlt="$sector['name'].' in Papua New Guinea'"
        photoWidth="900"
        photoHeight="600"
    />

    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-6">
            <h2 class="type-h2">Common problems we fix</h2>
            <ul class="mt-5 divide-y divide-rule border-y border-rule">
                @foreach($sector['painPoints'] as $point)
                    <li class="py-3.5 text-base text-ink">{{ $point }}</li>
                @endforeach
            </ul>

            <h2 class="mt-14 type-h2">How we help</h2>
            <p class="mt-4 text-base text-ink">{{ $sector['description'] }}.</p>
            <div class="mt-6">
                <x-service-rows :services="$services" />
            </div>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
