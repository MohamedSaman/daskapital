<x-layouts.app
    title="About Das Kapital Limited"
    description="Das Kapital Limited is a Port Moresby firm providing cloud bookkeeping, accounting and analytics, built on a long track record in accounting, bookkeeping, finance and business advisory across Papua New Guinea."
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

    <x-page-header
        title="About us"
        intro="Das Kapital Limited is a Port Moresby firm providing cloud bookkeeping, accounting and analytics, built on a long track record in accounting, bookkeeping, finance and business advisory across Papua New Guinea."
        :crumbs="[['label' => 'About']]"
        :photo="$officePhoto['src'] ?? null"
        photoAlt="The Das Kapital Limited office"
        :photoWidth="$officePhoto['width'] ?? 1200"
        :photoHeight="$officePhoto['height'] ?? 800"
    />

    {{-- Why we started: editorial grid --}}
    <section id="why-we-started" class="bg-white py-14 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="lg:col-span-4">
                <h2 class="type-h2 lg:sticky lg:top-28">Why we started</h2>
            </div>
            <div class="lg:col-span-8">
                <p class="type-lead text-ink">More and more businesses in Papua New Guinea run on cloud platforms like Xero, MYOB, QuickBooks, Zoho and others, but few local providers build their bookkeeping and analysis around these tools. We set up Das Kapital Limited to close that gap, combining qualified accounting expertise with cloud technology and AI-aided analysis.</p>
            </div>
        </div>
    </section>

    {{-- Mission and vision: the page's one primary band --}}
    <section id="mission" class="bg-brand-primary py-14 text-white sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">
            @foreach([['Our mission', \App\Data\CorporateProfile::MISSION], ['Our vision', \App\Data\CorporateProfile::VISION]] as [$label, $statement])
                <div>
                    <h2 class="text-sm font-semibold text-brand-tint-strong">{{ $label }}</h2>
                    <p class="mt-4 font-heading text-2xl leading-snug font-semibold tracking-tight text-white">{{ $statement }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- What we stand for: three columns with icon squares --}}
    <section id="values" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <h2 class="type-h2">What we stand for</h2>
            <ul class="mt-10 grid grid-cols-1 gap-10 md:grid-cols-3 md:gap-8">
                @foreach([
                    ['shield-check', 'Accuracy.', 'Books you can rely on.'],
                    ['lock', 'Confidentiality.', 'Your financial information stays private.'],
                    ['compass', 'Client-focused advice.', 'Advice built around your business, not a template.'],
                ] as [$icon, $value, $meaning])
                    <li class="border-t border-rule pt-6">
                        <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-tint-strong" aria-hidden="true">
                            <x-icon :name="$icon" class="h-6 w-6 text-brand-accent" />
                        </span>
                        <h3 class="mt-5 type-h3">{{ $value }}</h3>
                        <p class="mt-2 text-base text-slate-600">{{ $meaning }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-steps-strip :steps="$howWeWork" />

    <x-closing-cta />
</x-layouts.app>
