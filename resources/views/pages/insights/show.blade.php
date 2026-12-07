<x-layouts.app
    :title="$post->seo_title ?: $post->title.' | Kapital PNG'"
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
                    'name' => \App\Data\CorporateProfile::BRAND_NAME,
                    'legalName' => \App\Data\CorporateProfile::ENTITY_NAME,
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => \App\Data\CorporateProfile::BRAND_NAME,
                    'legalName' => \App\Data\CorporateProfile::ENTITY_NAME,
                    'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo-das-kapital.png')],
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

    <article class="py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep">Home</a>
                <span class="mx-1.5" aria-hidden="true">/</span>
                <a href="{{ route('insights.index') }}" class="hover:text-brand-teal-deep">Insights</a>
            </nav>

            <p class="mt-6 text-sm text-slate-500">
                {{ $post->category }} &middot;
                <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('j M Y') }}</time>
                &middot; {{ $post->read_minutes }} min read
            </p>

            <h1 class="mt-3 font-serif text-4xl font-medium tracking-tight sm:text-5xl">{{ $post->title }}</h1>

            <p class="mt-5 text-lg leading-relaxed text-slate-600">{{ $post->excerpt }}</p>

            <div class="mt-10 space-y-5 border-t border-rule pt-10 text-base leading-relaxed text-slate-700">
                @foreach(preg_split("/\r\n|\n\n|\r/", trim($post->body)) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if($relatedPosts->isNotEmpty())
                <h2 class="mt-16 font-serif text-2xl font-medium">More PNG Insights</h2>
                <ul class="mt-5 divide-y divide-rule border-y border-rule">
                    @foreach($relatedPosts as $related)
                        <li>
                            <a href="{{ route('insights.show', $related->slug) }}" class="block py-4 text-base font-medium text-slate-800 hover:text-brand-teal-deep">{{ $related->title }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </article>

    <x-closing-cta />
</x-layouts.app>
