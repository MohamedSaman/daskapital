<x-layouts.app
    :title="$post->seo_title ?: $post->title.' | DAS KAPITAL LIMITED'"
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
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => \App\Data\CorporateProfile::ENTITY_NAME,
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

    <article class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500 dark:text-zinc-400">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('insights.index') }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal">Insights</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900 dark:text-white">{{ $post->category }}</span>
            </nav>

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-10 dark:border-zinc-800 dark:bg-zinc-900/90">
                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            <span class="rounded-md bg-brand-teal/15 px-2.5 py-1 font-semibold text-brand-navy dark:text-brand-teal">{{ $post->category }}</span>
                            <time datetime="{{ $post->published_at?->toDateString() }}" class="text-slate-500 dark:text-zinc-400">
                                {{ $post->published_at?->format('d M Y') }}
                            </time>
                            <span class="text-slate-500 dark:text-zinc-400">&middot; {{ $post->read_minutes }} min read</span>
                        </div>

                        <h1 class="mt-4 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                            {{ $post->title }}
                        </h1>

                        <p class="mt-4 text-base font-medium leading-relaxed text-brand-navy dark:text-sky-300">
                            {{ $post->excerpt }}
                        </p>

                        <div class="mt-8 space-y-5 border-t border-slate-200/80 pt-8 text-base leading-relaxed text-slate-700 dark:border-zinc-800 dark:text-zinc-300">
                            @foreach(preg_split("/\r\n|\n\n|\r/", trim($post->body)) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>

                <aside class="space-y-6 lg:col-span-4">
                    <livewire:contact-form :topic="'Article Inquiry: '.$post->title" />

                    @if($relatedPosts->isNotEmpty())
                        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                            <h2 class="font-serif text-lg font-semibold">More PNG Insights</h2>
                            <ul class="mt-4 space-y-3">
                                @foreach($relatedPosts as $related)
                                    <li>
                                        <a href="{{ route('insights.show', $related->slug) }}" class="block rounded-lg border border-slate-200/80 p-3 hover:border-brand-teal dark:border-zinc-800">
                                            <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-teal-deep dark:text-brand-teal">{{ $related->category }}</span>
                                            <div class="mt-1 text-sm font-medium">{{ $related->title }}</div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </article>
</x-layouts.app>
