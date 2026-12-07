<x-layouts.app
    :title="$service['seoTitle']"
    :description="$service['seoDescription']"
    :canonical="route('services.show', $service['slug'])"
    :ogImage="$service['fallbackImage']"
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

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500 dark:text-zinc-400">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal">Services</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900 dark:text-white">{{ $service['shortTitle'] }}</span>
            </nav>

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <div class="relative h-60 w-full overflow-hidden sm:h-72">
                            <x-picture
                                :webp="ltrim($service['image'], '/')"
                                :fallback="ltrim($service['fallbackImage'], '/')"
                                :alt="$service['imageAlt']"
                                width="1000"
                                height="667"
                                :priority="true"
                                class="h-full w-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/95 via-brand-navy/45 to-transparent"></div>
                            <div class="absolute bottom-5 left-6 right-6 text-white">
                                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-teal-300">{{ $service['badge'] }}</span>
                                <h1 class="mt-1 font-serif text-3xl font-medium sm:text-4xl">{{ $service['title'] }}</h1>
                            </div>
                        </div>

                        <div class="p-6 sm:p-9">
                            <p class="text-lg font-medium text-brand-navy dark:text-sky-300">{{ $service['tagline'] }}</p>

                            <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                @foreach($service['highlights'] as $item)
                                    <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-950">
                                        <span class="block text-xs text-slate-600 dark:text-zinc-400">{{ $item['label'] }}</span>
                                        <span class="mt-1 block text-sm font-semibold">{{ $item['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <h2 class="mt-8 font-serif text-2xl font-medium">Scope &amp; Deliverables</h2>
                            <ul class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                @foreach($service['deliverables'] as $deliverable)
                                    <li class="flex items-start gap-2.5 text-sm">
                                        <x-icon name="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brand-teal" />
                                        <span class="text-slate-600 dark:text-zinc-400">{{ $deliverable }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <h2 class="mt-10 font-serif text-2xl font-medium">Common Questions</h2>
                            <div class="mt-4 space-y-3">
                                @foreach($service['faqs'] as $faq)
                                    <details class="group rounded-xl border border-slate-200/80 bg-slate-50 p-4 dark:border-zinc-800 dark:bg-zinc-950" open>
                                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-serif text-base font-semibold">
                                            <span>{{ $faq['q'] }}</span>
                                            <span class="text-brand-teal-deep dark:text-brand-teal">+</span>
                                        </summary>
                                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-zinc-400">{{ $faq['a'] }}</p>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6 lg:col-span-4">
                    <livewire:contact-form :topic="$service['title']" />

                    <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <h2 class="font-serif text-lg font-semibold">Other Services</h2>
                        <ul class="mt-4 space-y-2.5">
                            @foreach($otherServices as $other)
                                <li>
                                    <a href="{{ route('services.show', $other['slug']) }}" class="flex items-center justify-between rounded-lg border border-slate-200/80 p-3 text-sm font-medium hover:border-brand-teal dark:border-zinc-800">
                                        <span>{{ $other['shortTitle'] }}</span>
                                        <x-icon name="chevron-right" class="h-4 w-4 text-brand-teal" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>
