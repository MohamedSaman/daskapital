<x-layouts.app
    title="About Kapital PNG"
    description="Kapital PNG is a Port Moresby firm providing cloud bookkeeping and analytics, built on a long track record in accounting, bookkeeping, finance and business advisory across Papua New Guinea."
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

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <x-page-header
                title="About us"
                intro="Kapital PNG is a Port Moresby firm providing cloud bookkeeping and analytics, built on a long track record in accounting, bookkeeping, finance and business advisory across Papua New Guinea."
                :crumbs="[['label' => 'About']]"
            />

            <h2 class="mt-14 font-serif text-2xl font-medium">Why we started</h2>
            <p class="mt-4 text-base leading-relaxed text-slate-700">More and more businesses in Papua New Guinea run on cloud platforms like Xero, but few local providers build their bookkeeping and analysis around these tools. We set up Kapital PNG to close that gap, combining qualified accounting expertise with cloud technology and AI-aided analysis.</p>

            <h2 class="mt-14 font-serif text-2xl font-medium">Our mission</h2>
            <p class="mt-4 text-base leading-relaxed text-slate-700">{{ \App\Data\CorporateProfile::MISSION }}</p>

            <h2 class="mt-14 font-serif text-2xl font-medium">Our vision</h2>
            <p class="mt-4 text-base leading-relaxed text-slate-700">{{ \App\Data\CorporateProfile::VISION }}</p>

            <h2 class="mt-14 font-serif text-2xl font-medium">What we stand for</h2>
            <dl class="mt-5 divide-y divide-rule border-y border-rule">
                @foreach([
                    ['Accuracy.', 'Books you can rely on.'],
                    ['Confidentiality.', 'Your financial information stays private.'],
                    ['Client-focused advice.', 'Advice built around your business, not a template.'],
                ] as [$value, $meaning])
                    <div class="py-4 sm:flex sm:gap-4">
                        <dt class="text-base font-semibold text-slate-900 sm:w-1/3">{{ $value }}</dt>
                        <dd class="text-base text-slate-700">{{ $meaning }}</dd>
                    </div>
                @endforeach
            </dl>

            <h2 class="mt-14 font-serif text-2xl font-medium">Our team</h2>
            <p class="mt-4 text-base text-slate-700">{{ \App\Support\Copy::mark('[To confirm: team names, roles, qualifications and photos]') }}</p>
        </div>
    </section>

    <x-closing-cta />
</x-layouts.app>
