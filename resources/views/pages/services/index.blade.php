<x-layouts.app
    title="Cloud Accounting, Xero & AI Analytics Services PNG | DAS KAPITAL LIMITED"
    description="Explore DAS KAPITAL LIMITED's four core services for Papua New Guinea SMEs: Cloud Bookkeeping, AI-Aided Financial Analytics, Xero Setup & Migration, and Advisory Support."
    :canonical="route('services.index')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => route('services.index')],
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
                <span class="font-semibold text-slate-900 dark:text-white">Services</span>
            </nav>

            <div class="max-w-3xl">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">Our Services</span>
                <h1 class="mt-3 font-serif text-4xl font-medium tracking-tight sm:text-5xl">
                    Cloud Accounting &amp; AI Financial Analytics Suite
                </h1>
                <p class="mt-4 text-base text-slate-600 dark:text-zinc-400">
                    Purpose-built for Papua New Guinean SMEs using Xero and leading cloud accounting platforms.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2">
                @foreach($services as $service)
                    <article class="flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <div>
                            <div class="relative h-52 w-full overflow-hidden">
                                <x-picture
                                    :webp="ltrim($service['image'], '/')"
                                    :fallback="ltrim($service['fallbackImage'], '/')"
                                    :alt="$service['imageAlt']"
                                    width="1000"
                                    height="667"
                                    class="h-full w-full object-cover"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/90 via-brand-navy/40 to-transparent"></div>
                                <div class="absolute bottom-4 left-6 right-6 text-white">
                                    <span class="text-xs font-semibold uppercase tracking-[0.18em] text-teal-300">{{ $service['code'] }} &middot; {{ $service['badge'] }}</span>
                                    <h2 class="mt-1 font-serif text-2xl font-medium">{{ $service['title'] }}</h2>
                                </div>
                            </div>

                            <div class="p-6">
                                <p class="text-sm font-medium text-brand-navy dark:text-sky-300">{{ $service['tagline'] }}</p>
                                <ul class="mt-5 space-y-2.5">
                                    @foreach($service['deliverables'] as $deliverable)
                                        <li class="flex items-start gap-2 text-xs sm:text-sm">
                                            <x-icon name="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brand-teal" />
                                            <span class="text-slate-600 dark:text-zinc-400">{{ $deliverable }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-200/80 px-6 py-4 dark:border-zinc-800">
                            <a href="{{ route('services.show', $service['slug']) }}" class="text-xs font-semibold text-brand-teal-deep hover:text-brand-teal-deep hover:underline underline-offset-4 dark:hover:text-brand-teal dark:text-teal-300">
                                View Full Details &rarr;
                            </a>
                            <button
                                type="button"
                                onclick='window.openConsultationModal(@json($service["title"]))'
                                class="rounded-lg bg-brand-navy px-4 py-2 text-xs font-semibold text-white hover:bg-brand-navy-dark cursor-pointer dark:bg-teal-400 dark:text-zinc-950"
                            >
                                Enquire Now
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
