<x-layouts.app
    title="Accounting for PNG industries | Das Kapital"
    description="Bookkeeping and reporting for retail, import and export, hospitality, NGOs, agriculture, professional firms and start-ups in PNG."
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
                title="Industries we work with"
                intro="Every industry has its own bookkeeping problems. Here is what we focus on for each."
                :crumbs="[['label' => 'Industries']]"
            />

            <table class="mt-12 w-full border-y border-rule text-left">
                <thead>
                    <tr class="border-b border-rule text-sm text-slate-600">
                        <th scope="col" class="py-3 pr-6 font-medium">Industry</th>
                        <th scope="col" class="py-3 font-medium">What we focus on</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach($sectors as $sector)
                        <tr class="align-baseline">
                            <th scope="row" class="py-5 pr-6 font-heading text-lg leading-[1.1] font-semibold tracking-tight sm:w-2/5">
                                <a href="{{ route('sectors.show', $sector['slug']) }}" class="hover:text-brand-teal-deep">{{ $sector['name'] }}</a>
                            </th>
                            <td class="py-5 text-base text-slate-600">{{ $sector['description'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
