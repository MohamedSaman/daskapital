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
        :photo="$photo['src'] ?? null"
        :photoFallback="$photo['fallback'] ?? null"
        :photoAlt="$photo['alt'] ?? ''"
        :photoWidth="$photo['width'] ?? 900"
        :photoHeight="$photo['height'] ?? 600"
    />

    {{-- Problems and help side by side from lg --}}
    <section id="problems-help" class="bg-white py-14 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-14 px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
            <div class="lg:col-span-5">
                <h2 class="type-h2">Common problems we fix</h2>
                <ul class="mt-8 divide-y divide-rule border-y border-rule">
                    @foreach($sector['painPoints'] as $point)
                        <li class="py-4 text-base text-ink">{{ $point }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-7">
                <h2 class="type-h2">How we help</h2>
                <p class="mt-4 type-lead text-slate-600">{{ $sector['description'] }}.</p>
                <ul class="matched-services mt-8 divide-y divide-rule border-y border-rule">
                    @foreach($services as $service)
                        <li class="group flex items-start gap-4 py-6">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-brand-teal/12" aria-hidden="true">
                                <x-icon :name="$service['icon'] ?? 'file-text'" class="h-6 w-6 text-brand-teal-deep" />
                            </span>
                            <div>
                                <h3 class="type-h3">
                                    <a href="{{ route('services.show', $service['slug']) }}" class="hover:text-brand-teal-deep">{{ $service['title'] }}</a>
                                </h3>
                                <p class="mt-2 text-base text-slate-600">{{ $service['summary'] ?? $service['tagline'] }}</p>
                                <a href="{{ route('services.show', $service['slug']) }}" class="mt-3 inline-block text-sm font-semibold text-brand-teal-deep underline decoration-brand-teal/50 underline-offset-4 group-hover:translate-x-1 hover:decoration-current motion-safe:transition-transform">
                                    {{ $service['linkLabel'] ?? $service['shortTitle'] }}
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- The other industries as small photo tiles --}}
    <section id="other-industries" class="bg-page py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <h2 class="type-h2">Industries we work with</h2>
            <div class="mt-8">
                <x-industry-tiles :sectors="$otherSectors" :small="true" />
            </div>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
