<x-layouts.app
    :title="$service['seoTitle']"
    :description="$service['seoDescription']"
    :canonical="route('services.show', $service['slug'])"
    :ogImage="$service['fallbackImage'] ?: '/images/logo-das-kapital.png'"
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
                    'name' => \App\Data\CorporateProfile::BRAND_NAME,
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
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <x-page-header
                :title="$service['title']"
                :intro="$service['tagline']"
                :crumbs="[['label' => 'Services', 'url' => route('services.index')], ['label' => $service['title']]]"
            />

            @if($service['image'])
                <x-picture
                    :webp="ltrim($service['image'], '/')"
                    :fallback="ltrim($service['fallbackImage'], '/')"
                    :alt="$service['imageAlt']"
                    width="1000"
                    height="667"
                    :priority="true"
                    class="mt-10 h-64 w-full rounded-lg object-cover sm:h-80"
                />
            @endif

            <h2 class="mt-14 font-serif text-2xl font-medium">Scope &amp; Deliverables</h2>
            <ul class="mt-5 divide-y divide-rule border-y border-rule">
                @foreach($service['deliverables'] as $deliverable)
                    <li class="py-3.5 text-base text-slate-700">{{ $deliverable }}</li>
                @endforeach
            </ul>

            @if($service['faqs'])
                <h2 class="mt-14 font-serif text-2xl font-medium">Common Questions</h2>
                <dl class="mt-5 divide-y divide-rule border-y border-rule">
                    @foreach($service['faqs'] as $faq)
                        <div class="py-5">
                            <dt class="text-base font-semibold text-slate-900">{{ $faq['q'] }}</dt>
                            <dd class="mt-2 text-base leading-relaxed text-slate-600">{{ \App\Support\Copy::mark($faq['a']) }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            <p class="mt-14 text-base text-slate-700">
                <span class="font-semibold">Other Services:</span>
                @foreach($otherServices as $other)
                    <a href="{{ route('services.show', $other['slug']) }}" class="text-brand-teal-deep underline underline-offset-4">{{ $other['shortTitle'] }}</a>@if(! $loop->last) &middot; @endif
                @endforeach
            </p>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
