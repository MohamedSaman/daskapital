<x-layouts.app
    title="How we work | Kapital PNG"
    description="Five steps from your first conversation to books that stay current, with reports and regular check-ins."
    :canonical="route('process')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'How we work', 'item' => route('process')],
                ],
            ];
            $howToSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'HowTo',
                'name' => 'How Kapital PNG works with you',
                'step' => array_map(fn ($step, $idx) => [
                    '@type' => 'HowToStep',
                    'position' => $idx + 1,
                    'name' => $step['title'],
                    'text' => $step['what'],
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
                        title="How we work"
                        intro="Five steps from your first conversation to books that stay current."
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
                            <th scope="col" class="py-3 font-medium">What we need from you</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        @foreach($howWeWork as $index => $step)
                            <tr class="align-baseline">
                                <th scope="row" class="py-5 pr-6 text-base font-semibold sm:w-1/4">{{ $index + 1 }}. {{ $step['title'] }}</th>
                                <td class="py-5 pr-6 text-base leading-relaxed text-slate-600">{{ $step['what'] }}</td>
                                <td class="py-5 text-base leading-relaxed text-slate-600">{{ $step['needs'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-6 text-base text-slate-700">{{ \App\Support\Copy::mark('[To confirm: typical time for steps 1 and 2]') }}</p>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
