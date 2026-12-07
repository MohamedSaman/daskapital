<x-layouts.app
    title="PNG Cloud Accounting, Xero & AI Insights | DAS KAPITAL LIMITED"
    description="Practical guides for Papua New Guinea SMEs on Xero cloud bookkeeping, PNG GST compliance, software migration, and AI-aided financial analytics."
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

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500 dark:text-zinc-400">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal">Home</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900 dark:text-white">Insights</span>
            </nav>

            <div class="max-w-3xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">Knowledge Hub</span>
                <h1 class="mt-3 font-serif text-4xl font-medium tracking-tight sm:text-5xl">
                    PNG Cloud Bookkeeping &amp; AI Insights
                </h1>
                <p class="mt-4 text-base text-slate-600 dark:text-zinc-400">
                    Practical guidance from our Port Moresby specialists on Xero workflows, PNG statutory compliance, and AI-powered financial visibility.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($posts as $post)
                    <article class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="rounded-md bg-brand-teal/15 px-2.5 py-1 font-semibold text-brand-navy dark:text-brand-teal">{{ $post->category }}</span>
                                <span class="text-slate-500 dark:text-zinc-400">{{ $post->read_minutes }} min read</span>
                            </div>
                            <h2 class="mt-4 font-serif text-xl font-medium leading-snug">
                                <a href="{{ route('insights.show', $post->slug) }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-zinc-400">
                                {{ $post->excerpt }}
                            </p>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-slate-200/80 pt-4 text-xs dark:border-zinc-800">
                            <time datetime="{{ $post->published_at?->toDateString() }}" class="text-slate-500 dark:text-zinc-400">
                                {{ $post->published_at?->format('d M Y') }}
                            </time>
                            <a href="{{ route('insights.show', $post->slug) }}" class="font-semibold text-brand-teal-deep hover:text-brand-teal-deep hover:underline underline-offset-4 dark:hover:text-brand-teal dark:text-teal-300">
                                Read Article &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-600 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400">
                        New PNG cloud accounting insights are being prepared.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.app>
