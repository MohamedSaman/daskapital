<x-layouts.app
    title="Industries & Sectors We Serve in Papua New Guinea | DAS KAPITAL LIMITED"
    description="Tailored Xero cloud bookkeeping and AI financial analytics for PNG retail, import/export, professional practices, hospitality, NGOs, agriculture, and start-ups."
    :canonical="route('sectors.index')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Industries', 'item' => route('sectors.index')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep">Home</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900">Industries</span>
            </nav>

            <div class="max-w-3xl">
                <h1 class="font-serif text-4xl font-medium tracking-tight sm:text-5xl">
                    Papua New Guinea Industries &amp; SME Sectors
                </h1>
                <p class="mt-4 text-base text-slate-600">
                    Industry-tailored Xero workflows and AI KPI monitoring built around PNG commercial realities.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($sectors as $sector)
                    <article class="flex flex-col justify-between overflow-hidden rounded-2xl border border-rule bg-white">
                        <div>
                            <div class="h-44 w-full overflow-hidden">
                                <x-picture
                                    :webp="ltrim($sector['image'], '/')"
                                    :fallback="ltrim($sector['fallbackImage'], '/')"
                                    :alt="$sector['name']"
                                    width="900"
                                    height="600"
                                    class="h-full w-full object-cover"
                                />
                            </div>
                            <div class="p-6">
                                <h2 class="font-serif text-xl font-medium">{{ $sector['name'] }}</h2>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $sector['description'] }}</p>
                            </div>
                        </div>

                        <div class="border-t border-slate-200/80 px-6 py-4">
                            <a href="{{ route('sectors.show', $sector['slug']) }}" class="text-xs font-semibold text-brand-teal-deep hover:text-brand-teal-deep hover:underline underline-offset-4">
                                View Sector Workflow
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
