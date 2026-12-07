<x-layouts.app
    title="How We Work — 5-Step Cloud Onboarding & Delivery | DAS KAPITAL LIMITED"
    description="See how DAS KAPITAL LIMITED transitions PNG businesses onto Xero cloud bookkeeping and AI-aided financial analytics in five structured steps."
    :canonical="route('process')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'How We Work', 'item' => route('process')],
                ],
            ];
            $howToSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'HowTo',
                'name' => 'How DAS KAPITAL LIMITED Transitions PNG SMEs to Cloud Bookkeeping & AI Analytics',
                'step' => array_map(fn ($step, $idx) => [
                    '@type' => 'HowToStep',
                    'position' => $idx + 1,
                    'name' => $step['title'],
                    'text' => $step['description'],
                ], $howWeWork, array_keys($howWeWork)),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
        <script type="application/ld+json">{!! json_encode($howToSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-end gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <x-page-header
                        title="Five Structured Steps to Real-Time Financial Clarity"
                        intro="Whether you are moving off spreadsheets or already running Xero, our Port Moresby team follows a predictable, low-disruption onboarding and monthly delivery cycle built for Papua New Guinea SMEs."
                        :crumbs="[['label' => 'How we work']]"
                    />
                </div>
                <div class="lg:col-span-5">
                    <x-picture
                        webp="images/about-advisory.webp"
                        fallback="images/about-advisory.jpg"
                        alt="Accountants working through a client's books on a laptop"
                        width="1200"
                        height="800"
                        :priority="true"
                        class="h-64 w-full rounded-lg object-cover"
                    />
                </div>
            </div>

            <div class="mt-14 overflow-x-auto">
                <table class="w-full min-w-[36rem] border-y border-rule text-left">
                    <thead>
                        <tr class="border-b border-rule text-sm text-slate-500">
                            <th scope="col" class="py-3 pr-6 font-medium">Step</th>
                            <th scope="col" class="py-3 pr-6 font-medium">What we do</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        @foreach($howWeWork as $index => $step)
                            <tr class="align-baseline">
                                <th scope="row" class="py-5 pr-6 text-base font-semibold sm:w-1/3">{{ $index + 1 }}. {{ $step['title'] }}</th>
                                <td class="py-5 pr-6 text-base leading-relaxed text-slate-600">{{ $step['description'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
