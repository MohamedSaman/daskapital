<x-layouts.app
    title="Industries We Serve in Papua New Guinea | DAS KAPITAL LIMITED"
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

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-page-header
                title="Papua New Guinea Industries"
                intro="Industry-tailored Xero workflows and AI KPI monitoring built around PNG commercial realities."
                :crumbs="[['label' => 'Industries']]"
            />

            <table class="mt-12 w-full border-y border-rule text-left">
                <thead>
                    <tr class="border-b border-rule text-sm text-slate-500">
                        <th scope="col" class="py-3 pr-6 font-medium">Industry</th>
                        <th scope="col" class="py-3 font-medium">What we focus on</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach($sectors as $sector)
                        <tr class="align-baseline">
                            <th scope="row" class="py-5 pr-6 font-serif text-lg font-medium sm:w-2/5">
                                <a href="{{ route('sectors.show', $sector['slug']) }}" class="hover:text-brand-teal-deep">{{ $sector['name'] }}</a>
                            </th>
                            <td class="py-5 text-base leading-relaxed text-slate-600">{{ $sector['focus'] ?? $sector['description'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
