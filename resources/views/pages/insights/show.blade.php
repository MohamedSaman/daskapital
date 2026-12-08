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
            <p class="mt-5 text-sm text-slate-600">
                {{ $post->category }} &middot;
                <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('j M Y') }}</time>
                &middot; {{ $post->read_minutes }} min read
            </p>
        </x-page-header>

        <div class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-6">
            <div class="space-y-5 text-base text-ink">
                @foreach(preg_split("/\r\n|\n\n|\r/", trim($post->body)) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if($relatedPosts->isNotEmpty())
                <h2 class="mt-16 type-h2">More insights</h2>
                <ul class="mt-5 divide-y divide-rule border-y border-rule">
                    @foreach($relatedPosts as $related)
                        <li>
                            <a href="{{ route('insights.show', $related->slug) }}" class="block py-4 text-base font-medium text-ink hover:text-brand-teal-deep">{{ $related->title }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        </div>
    </article>

    <x-closing-cta />
</x-layouts.app>
