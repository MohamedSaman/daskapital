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
    >
        <x-slot:above>
            <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-teal/12" aria-hidden="true">
                <x-icon :name="$service['icon'] ?? 'file-text'" class="h-6 w-6 text-brand-teal-deep" />
            </span>
        </x-slot:above>
        <x-slot:actions>
            <a href="{{ route('book-assessment') }}" data-quick-booking class="inline-flex h-12 items-center rounded-lg bg-brand-navy px-6 text-base font-semibold text-white transition-colors hover:bg-brand-navy-dark">
                Book a free assessment
            </a>
        </x-slot:actions>
    </x-page-header>

    @php
        // Sections after the header alternate white and page-white, starting with white.
        $tones = ['bg-white', 'bg-page'];
        $next = 0;
        $tone = function () use (&$next, $tones) { return $tones[$next++ % 2]; };
    @endphp

    {{-- What's included: two-column checklist --}}
    <section id="included" class="{{ $tone() }} py-14 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12 lg:px-8">
            <h2 class="type-h2 lg:col-span-4">What's included</h2>
            <ul class="grid grid-cols-1 gap-x-10 border-t border-rule sm:grid-cols-2 lg:col-span-8">
                @foreach($service['deliverables'] as $deliverable)
                    <li class="flex items-start gap-3 border-b border-rule py-4 text-base text-ink">
                        <x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-brand-teal-deep" />
                        <span>{{ $deliverable }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @if($service['outcomes'] ?? [])
        {{-- What you get (cloud bookkeeping only): ruled list --}}
        <section id="outcomes" class="{{ $tone() }} py-14 sm:py-20">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12 lg:px-8">
                <h2 class="type-h2 lg:col-span-4">What you get</h2>
                <ul class="divide-y divide-rule border-y border-rule lg:col-span-8">
                    @foreach($service['outcomes'] as $outcome)
                        <li class="py-4 text-base text-ink">{{ $outcome }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if($service['faqs'])
        {{-- Questions: native details/summary accordion, ruled, plus/minus --}}
        <section id="questions" class="{{ $tone() }} py-14 sm:py-20">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12 lg:px-8">
                <h2 class="type-h2 lg:col-span-4">Questions</h2>
                <div class="faq border-t border-rule lg:col-span-8">
                    @foreach($service['faqs'] as $faq)
                        <details class="group border-b border-rule">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 text-lg font-semibold text-ink hover:text-brand-teal-deep focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-teal-deep [&::-webkit-details-marker]:hidden">
                                <span>{{ $faq['q'] }}</span>
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-teal/12 text-brand-teal-deep" aria-hidden="true">
                                    <x-icon name="plus" class="h-4 w-4 group-open:hidden" />
                                    <x-icon name="minus" class="hidden h-4 w-4 group-open:block" />
                                </span>
                            </summary>
                            <p class="pb-6 pr-14 text-base text-slate-600">{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($related)
        {{-- Related: two ruled rows with the linked page's icon --}}
        <section id="related" class="{{ $tone() }} py-14 sm:py-20">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12 lg:px-8">
                <h2 class="type-h2 lg:col-span-4">Related</h2>
                <ul class="divide-y divide-rule border-y border-rule lg:col-span-8">
                    @foreach($related as $link)
                        <li>
                            <a href="{{ url($link['path']) }}" class="group flex items-center gap-4 py-5 text-lg font-semibold text-ink hover:text-brand-teal-deep">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-brand-teal/12" aria-hidden="true">
                                    <x-icon :name="$link['icon']" class="h-6 w-6 text-brand-teal-deep" />
                                </span>
                                <span class="flex-1">{{ $link['label'] }}</span>
                                <x-icon name="chevron-right" class="h-5 w-5 shrink-0 text-brand-teal-deep group-hover:translate-x-1 motion-safe:transition-transform" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <x-closing-cta :tone="str_replace('bg-', '', $tone())" />
</x-layouts.app>
