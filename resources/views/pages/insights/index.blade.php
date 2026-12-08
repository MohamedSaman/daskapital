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

    <x-page-header
        title="Insights"
        intro="Practical articles on Xero, GST, payroll and cash flow for businesses in Papua New Guinea."
        :crumbs="[['label' => 'Insights']]"
    />

    <section id="articles" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            @if($posts->isEmpty())
                <p class="border-y border-rule py-8 text-base text-slate-600">No articles yet.</p>
            @else
                @php
                    $featured = $posts->first();
                    $rest = $posts->slice(1);
                @endphp

                {{-- The newest article, featured --}}
                <article class="insight-featured grid grid-cols-1 gap-6 rounded-lg border border-rule bg-white p-6 sm:p-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-7">
                        <p class="text-sm text-slate-600">
                            {{ $featured->category }} &middot; {{ $featured->read_minutes }} min read
                        </p>
                        <h2 class="mt-4 type-h2">
                            <a href="{{ route('insights.show', $featured->slug) }}" class="hover:text-brand-teal-deep">{{ $featured->title }}</a>
                        </h2>
                        <time datetime="{{ $featured->published_at?->toDateString() }}" class="mt-5 block text-sm text-slate-600">{{ $featured->published_at?->format('j M Y') }}</time>
                    </div>
                    <p class="type-lead text-slate-600 lg:col-span-5 lg:self-end">{{ $featured->excerpt }}</p>
                </article>

                @if($rest->isNotEmpty())
                    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($rest as $post)
                            <x-insight-card :post="$post" level="h2" />
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layouts.app>
