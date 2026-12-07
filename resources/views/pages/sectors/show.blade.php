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

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500 dark:text-zinc-400">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('sectors.index') }}" class="hover:text-brand-teal-deep dark:hover:text-brand-teal">Industries</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900 dark:text-white">{{ $sector['name'] }}</span>
            </nav>

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <div class="relative h-60 w-full overflow-hidden sm:h-72">
                            <x-picture
                                :webp="ltrim($sector['image'], '/')"
                                :fallback="ltrim($sector['fallbackImage'], '/')"
                                :alt="$sector['name'].' in Papua New Guinea'"
                                width="900"
                                height="600"
                                :priority="true"
                                class="h-full w-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/95 via-brand-navy/45 to-transparent"></div>
                            <div class="absolute bottom-5 left-6 right-6 text-white">
                                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-teal-300">KPI Focus &middot; {{ $sector['kpiFocus'] }}</span>
                                <h1 class="mt-1 font-serif text-3xl font-medium sm:text-4xl">{{ $sector['name'] }}</h1>
                            </div>
                        </div>

                        <div class="p-6 sm:p-9">
                            <p class="text-lg font-medium text-brand-navy dark:text-sky-300">{{ $sector['description'] }}</p>

                            <h2 class="mt-8 font-serif text-2xl font-medium">Key Challenges We Solve</h2>
                            <ul class="mt-4 space-y-3">
                                @foreach($sector['painPoints'] as $point)
                                    <li class="flex items-start gap-2.5 text-sm">
                                        <x-icon name="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brand-teal" />
                                        <span class="text-slate-600 dark:text-zinc-400">{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <h2 class="mt-10 font-serif text-2xl font-medium">Recommended Services for This Sector</h2>
                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach($services as $service)
                                    <a href="{{ route('services.show', $service['slug']) }}" class="rounded-xl border border-slate-200/80 bg-slate-50 p-4 transition-colors hover:border-brand-teal dark:border-zinc-800 dark:bg-zinc-950">
                                        <span class="text-xs font-semibold text-brand-teal-deep dark:text-brand-teal">{{ $service['code'] }}</span>
                                        <h3 class="mt-1 font-serif text-base font-semibold">{{ $service['shortTitle'] }}</h3>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-zinc-400">{{ $service['badge'] }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6 lg:col-span-4">
                    <livewire:contact-form :topic="'Sector Inquiry: '.$sector['name']" />

                    <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <h2 class="font-serif text-lg font-semibold">Other PNG Industries</h2>
                        <ul class="mt-4 space-y-2">
                            @foreach($otherSectors as $other)
                                <li>
                                    <a href="{{ route('sectors.show', $other['slug']) }}" class="flex items-center justify-between rounded-lg border border-slate-200/80 p-3 text-xs font-medium hover:border-brand-teal dark:border-zinc-800">
                                        <span>{{ $other['name'] }}</span>
                                        <x-icon name="chevron-right" class="h-4 w-4 text-brand-teal" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>
