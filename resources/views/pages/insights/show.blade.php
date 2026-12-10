<x-layouts.app
    :title="$post->seo_title ?: $post->title.' | '.\App\Data\CorporateProfile::SHORT_NAME"
    :description="$post->seo_description ?: $post->excerpt"
    :canonical="route('insights.show', $post->slug)"
    ogType="article"
>
    @push('structured-data')
        @php
            $articleSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $post->title,
                'description' => $post->excerpt,
                'datePublished' => $post->published_at?->toIso8601String(),
                'dateModified' => $post->updated_at?->toIso8601String(),
                'author' => [
                    '@type' => 'Organization',
                    'name' => \App\Data\CorporateProfile::ENTITY_NAME,
                    'legalName' => \App\Data\CorporateProfile::ENTITY_NAME,
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => \App\Data\CorporateProfile::ENTITY_NAME,
                    'legalName' => \App\Data\CorporateProfile::ENTITY_NAME,
                    'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo-mark-das-kapital.png')],
                ],
                'mainEntityOfPage' => route('insights.show', $post->slug),
            ];

            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => route('insights.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => route('insights.show', $post->slug)],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <article>
        <x-page-header
            :title="$post->title"
            :intro="$post->excerpt"
            :crumbs="[['label' => 'Insights', 'url' => route('insights.index')]]"
        >
            {{-- Category, date and read time under the H1 (the intro follows it). --}}
            <x-slot:meta>
                <p class="article-meta mt-4 text-sm text-slate-600">
                    {{ $post->category }} &middot;
                    <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('j M Y') }}</time>
                    &middot; {{ $post->read_minutes }} min read
                </p>
            </x-slot:meta>
        </x-page-header>

        <div class="bg-white py-14 sm:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                {{-- Body as Markdown: headings, lists and links; raw HTML is escaped and unsafe links are dropped. --}}
                <div class="article-body max-w-[68ch] text-lg text-ink">
                    {!! \Illuminate\Support\Str::markdown(trim($post->body), ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}
                </div>
            </div>
        </div>
    </article>

    @if($relatedPosts->isNotEmpty())
        <section id="more-insights" class="bg-page py-14 sm:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <h2 class="type-h2">More insights</h2>
                    <a href="{{ route('insights.index') }}" class="text-sm font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-primary-dark">All insights</a>
                </div>
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach($relatedPosts as $related)
                        <x-insight-card :post="$related" level="h3" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-closing-cta :tone="$relatedPosts->isNotEmpty() ? 'white' : 'page'" />
</x-layouts.app>
