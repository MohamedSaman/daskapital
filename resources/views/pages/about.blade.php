<x-layouts.app
    title="About DAS KAPITAL LIMITED | Port Moresby Cloud Accounting & Advisory"
    description="Learn about DAS KAPITAL LIMITED (Kapital PNG), our mission, vision, Port Moresby accounting governance, and 5-step cloud transition process for PNG SMEs."
    :canonical="route('about')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => route('about')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="border-b border-slate-200 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep">Home</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900">About DAS KAPITAL LIMITED</span>
            </nav>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <h1 class="font-serif text-4xl font-medium tracking-tight sm:text-5xl">
                        Qualified Port Moresby Accounting. Built for the Cloud Era.
                    </h1>
                    <div class="mt-6 space-y-4 text-base leading-relaxed text-slate-600">
                        <p>
                            <strong class="text-slate-900">DAS KAPITAL LIMITED</strong> is a trusted Port Moresby-based consulting firm with a long-standing track record in accounting, bookkeeping, finance, and business advisory services across Papua New Guinea.
                        </p>
                        <p>
                            We were established to meet a specific and growing need: Papua New Guinean small and medium enterprises (SMEs) increasingly run their businesses on cloud platforms such as <strong class="text-slate-900">Xero</strong>, yet very few local providers offer bookkeeping and financial analysis built specifically around these tools.
                        </p>
                        <p>
                            Under our <strong class="text-slate-900">Kapital PNG</strong> cloud bookkeeping and AI-aided analytics practice, we combine qualified accounting expertise with modern cloud technology to give business owners real-time visibility over their numbers, wherever they are.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-5 lg:col-span-5">
                    <div class="rounded-2xl border border-brand-navy/15 bg-brand-navy p-6 text-white sm:p-7">
                        <span class="text-xs font-semibold text-teal-300">Our Mission</span>
                        <p class="mt-3 font-serif text-lg leading-relaxed">&ldquo;{{ \App\Data\CorporateProfile::MISSION }}&rdquo;</p>
                    </div>
                    <div class="rounded-2xl border border-rule bg-white p-6 sm:p-7">
                        <span class="text-xs font-semibold text-brand-teal-deep">Our Vision</span>
                        <p class="mt-3 font-serif text-lg leading-relaxed">&ldquo;{{ \App\Data\CorporateProfile::VISION }}&rdquo;</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-medium tracking-tight">Why Choose DAS KAPITAL LIMITED</h2>
            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($whyChooseUs as $reason)
                    <div class="rounded-2xl border border-rule bg-white p-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-navy/10 text-brand-navy">
                            <x-icon :name="$reason['icon']" class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 font-serif text-lg font-semibold">{{ $reason['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $reason['description'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-16 rounded-2xl border border-rule bg-white p-8">
                <h2 class="font-serif text-2xl font-medium">Five Structured Steps to Real-Time Clarity</h2>
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach($howWeWork as $step)
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-4">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-brand-teal/15 text-xs font-semibold text-brand-navy">{{ $step['step'] }}</span>
                            <h3 class="mt-3 font-serif text-base font-semibold">{{ $step['title'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $step['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
