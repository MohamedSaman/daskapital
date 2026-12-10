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
        :intro="$sector['focusLine']"
        :crumbs="[['label' => 'Industries', 'url' => route('sectors.index')], ['label' => $sector['name']]]"
        :photo="$photo['src'] ?? null"
        :photoFallback="$photo['fallback'] ?? null"
        :photoAlt="$photo['alt'] ?? ''"
        :photoWidth="$photo['width'] ?? 900"
        :photoHeight="$photo['height'] ?? 600"
    />

    {{-- The description, "How we help" as a two-column checklist with accent checks, then the outcome on the tint --}}
    <section id="overview" class="bg-white py-14 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12 lg:px-8">
            <p class="industry-description type-lead text-slate-700 lg:col-span-8">{{ $sector['description'] }}</p>

            <h2 class="type-h2 mt-6 lg:col-span-4 lg:col-start-1">How we help</h2>
            <ul class="how-we-help grid grid-cols-1 gap-x-10 border-t border-rule sm:grid-cols-2 lg:col-span-8 lg:mt-6">
                @foreach($sector['howWeHelp'] as $item)
                    <li class="flex items-start gap-3 border-b border-rule py-4 text-base text-ink">
                        <x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-brand-accent" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>

            <p class="industry-outcome rounded-xl bg-brand-tint px-6 py-5 text-lg text-ink lg:col-span-8 lg:col-start-5"><strong class="font-semibold">Outcome:</strong> {{ $sector['outcome'] }}</p>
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
