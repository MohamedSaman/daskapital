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

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <x-page-header
                :title="$sector['name']"
                :intro="$sector['description']"
                :crumbs="[['label' => 'Industries', 'url' => route('sectors.index')], ['label' => $sector['name']]]"
            />

            <x-picture
                :webp="ltrim($sector['image'], '/')"
                :fallback="ltrim($sector['fallbackImage'], '/')"
                :alt="$sector['name'].' in Papua New Guinea'"
                width="900"
                height="600"
                :priority="true"
                class="mt-10 h-64 w-full rounded-lg object-cover sm:h-80"
            />

            <h2 class="mt-14 font-serif text-2xl font-medium">Key Challenges We Solve</h2>
            <ul class="mt-5 divide-y divide-rule border-y border-rule">
                @foreach($sector['painPoints'] as $point)
                    <li class="py-3.5 text-base text-slate-700">{{ $point }}</li>
                @endforeach
            </ul>

            <h2 class="mt-14 font-serif text-2xl font-medium">Recommended Services for This Industry</h2>
            <div class="mt-5">
                <x-service-rows :services="$services" />
            </div>

            <p class="mt-14 text-base text-slate-700">
                <span class="font-semibold">Other PNG Industries:</span>
                @foreach($otherSectors as $other)
                    <a href="{{ route('sectors.show', $other['slug']) }}" class="text-brand-teal-deep underline underline-offset-4">{{ $other['shortName'] ?? $other['name'] }}</a>@if(! $loop->last) &middot; @endif
                @endforeach
            </p>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
