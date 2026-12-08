<x-layouts.app
    title="How we work | Das Kapital"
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
                'name' => 'How Das Kapital Limited works with you',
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

    <x-page-header
        title="How we work"
        intro="Five steps from your first conversation to books that stay current."
        :crumbs="[['label' => 'How we work']]"
    />

    {{-- Vertical timeline: large deep-teal numbers on a thin rule; what we do and what we need side by side from md --}}
    <section id="steps" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <ol class="timeline max-w-5xl">
                @foreach($howWeWork as $index => $step)
                    <li @class([
                        'timeline-step relative grid grid-cols-[3.5rem_1fr] gap-x-5 sm:grid-cols-[5rem_1fr] sm:gap-x-8',
                        'pb-12 sm:pb-14' => ! $loop->last,
                    ])>
                        @unless($loop->last)
                            {{-- The rule joining this number to the next. --}}
                            <span class="absolute top-16 bottom-2 left-7 w-px bg-rule sm:top-20 sm:left-10" aria-hidden="true"></span>
                        @endunless
                        <span class="text-center font-heading text-5xl leading-none font-semibold text-brand-teal-deep sm:text-6xl">{{ $index + 1 }}</span>
                        <div class="pt-1.5 sm:pt-2.5">
                            <h2 class="type-h3">{{ $step['title'] }}</h2>
                            <dl class="mt-5 grid grid-cols-1 gap-5 border-t border-rule pt-5 md:grid-cols-2 md:gap-10">
                                <div>
                                    <dt class="text-sm font-semibold text-slate-600">What we do</dt>
                                    <dd class="mt-1.5 text-base text-ink">{{ $step['what'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-semibold text-slate-600">What we need from you</dt>
                                    <dd class="mt-1.5 text-base text-ink">{{ $step['needs'] }}</dd>
                                </div>
                            </dl>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <x-closing-cta tone="page" />
</x-layouts.app>
