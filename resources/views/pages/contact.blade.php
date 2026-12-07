<x-layouts.app
    title="Contact DAS KAPITAL LIMITED | Port Moresby Cloud Bookkeeping Desk"
    description="Contact DAS KAPITAL LIMITED in Vision City, Waigani, Port Moresby. Call +675 75388212 or email daskapitalltd@gmail.com to book a Xero & AI analytics discovery call."
    :canonical="route('contact')"
>
    @push('structured-data')
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact', 'item' => route('contact')],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <x-page-header
                        title="Talk to DAS KAPITAL LIMITED"
                        intro="Ready to move your bookkeeping to Xero and put AI-aided insight behind your numbers? Contact our team today."
                        :crumbs="[['label' => 'Contact']]"
                    />

                    <dl class="mt-10 divide-y divide-rule border-y border-rule text-base">
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-500">Phone</dt>
                            <dd class="col-span-2"><a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="font-semibold text-brand-navy underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a></dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-500">Email</dt>
                            <dd class="col-span-2 break-all"><a href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}" class="font-semibold text-brand-navy underline underline-offset-4">{{ \App\Data\CorporateProfile::EMAIL }}</a></dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-500">Office Address</dt>
                            <dd class="col-span-2 text-slate-700">{{ \App\Data\CorporateProfile::ADDRESS }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-7">
                    <livewire:contact-form />
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
