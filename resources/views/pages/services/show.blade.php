<x-layouts.app
    :title="$service['seoTitle']"
    :description="$service['seoDescription']"
    :canonical="route('services.show', $service['slug'])"
    :ogImage="$service['fallbackImage'] ?: '/images/og-das-kapital.png'"
>
    @push('structured-data')
        @php
            $serviceSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $service['title'],
                'description' => $service['seoDescription'],
                'provider' => [
                    '@type' => 'AccountingService',
                    'name' => \App\Data\CorporateProfile::ENTITY_NAME,
                    'legalName' => \App\Data\CorporateProfile::ENTITY_NAME,
                    'telephone' => \App\Data\CorporateProfile::PHONE,
                    'email' => \App\Data\CorporateProfile::EMAIL,
                ],
                'areaServed' => 'Papua New Guinea',
                'url' => route('services.show', $service['slug']),
            ];

            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => route('services.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $service['title'], 'item' => route('services.show', $service['slug'])],
                ],
            ];

            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
                ], $service['faqs']),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
        @if($faqSchema['mainEntity'])
            <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
        @endif
    @endpush

    <x-page-header
        :title="$service['title']"
        :intro="$service['tagline']"
        :crumbs="[['label' => 'Services', 'url' => route('services.index')], ['label' => $service['title']]]"
        :photo="$service['image'] ? ltrim($service['image'], '/') : null"
        :photoFallback="$service['image'] ? ltrim($service['fallbackImage'], '/') : null"
        :photoAlt="$service['imageAlt']"
        photoWidth="1000"
        photoHeight="667"
    />

    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-6">
            <h2 class="type-h2">What's included</h2>
            <ul class="mt-5 divide-y divide-rule border-y border-rule">
                @foreach($service['deliverables'] as $deliverable)
                    <li class="py-3.5 text-base text-ink">{{ $deliverable }}</li>
                @endforeach
            </ul>

            @if($service['outcomes'] ?? [])
                <h2 class="mt-14 type-h2">What you get</h2>
                <ul class="mt-5 divide-y divide-rule border-y border-rule">
                    @foreach($service['outcomes'] as $outcome)
                        <li class="py-3.5 text-base text-ink">{{ $outcome }}</li>
                    @endforeach
                </ul>
            @endif

            @if($service['faqs'])
                <h2 class="mt-14 type-h2">Questions</h2>
                <dl class="mt-5 divide-y divide-rule border-y border-rule">
                    @foreach($service['faqs'] as $faq)
                        <div class="py-5">
                            <dt class="text-base font-semibold text-ink">{{ $faq['q'] }}</dt>
                            <dd class="mt-2 text-base text-slate-600">{{ $faq['a'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            @if($service['related'] ?? [])
                <p class="mt-14 text-base text-ink">
                    <span class="font-semibold">Related:</span>
                    @foreach($service['related'] as $related)
                        <a href="{{ url($related['path']) }}" class="text-brand-teal-deep underline underline-offset-4">{{ $related['label'] }}</a>@if(! $loop->last) &middot; @endif
                    @endforeach
                </p>
            @endif
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
