<x-layouts.app
    title="Contact us | Kapital PNG"
    description="Call, WhatsApp or email Kapital PNG in Port Moresby about bookkeeping, Xero and financial reporting."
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
                        title="Contact us"
                        intro="Call us, send a WhatsApp message, or use the form and we'll reply within [To confirm: reply time]."
                        :crumbs="[['label' => 'Contact']]"
                    />

                    <dl class="mt-10 divide-y divide-rule border-y border-rule text-base">
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-500">Phone</dt>
                            <dd class="col-span-2 text-slate-700"><a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="font-semibold text-brand-navy underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a></dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-500">WhatsApp</dt>
                            <dd class="col-span-2 text-slate-700"><a href="https://wa.me/67575388212" class="font-semibold text-brand-navy underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a> {{ \App\Support\Copy::mark('[To confirm: is +675 7538 8212 on WhatsApp?]') }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-500">Email</dt>
                            <dd class="col-span-2 text-slate-700"><a href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}" class="break-all font-semibold text-brand-navy underline underline-offset-4">{{ \App\Data\CorporateProfile::EMAIL }}</a> {{ \App\Support\Copy::mark('[To confirm: business email on daskapitalpng.com]') }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-500">Postal address</dt>
                            <dd class="col-span-2 text-slate-700">{{ \App\Data\CorporateProfile::ADDRESS }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-500">Office</dt>
                            <dd class="col-span-2 text-slate-700">{{ \App\Support\Copy::mark('[To confirm: street address and opening hours]') }}</dd>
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
