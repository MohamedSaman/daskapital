<x-layouts.app
    title="Contact us | Das Kapital"
    description="Call, WhatsApp or email Das Kapital Limited in Port Moresby about bookkeeping, Xero and financial reporting."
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
                        intro="Call us, send a WhatsApp message, or use the form and we'll get back to you as soon as possible."
                        :crumbs="[['label' => 'Contact']]"
                    />

                    <dl class="mt-10 divide-y divide-rule border-y border-rule text-base">
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-600">Phone</dt>
                            <dd class="col-span-2 text-ink"><a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="font-semibold text-brand-navy underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a></dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-600">WhatsApp</dt>
                            <dd class="col-span-2 text-ink"><a href="https://wa.me/67575388212" class="font-semibold text-brand-navy underline underline-offset-4">{{ \App\Data\CorporateProfile::PHONE }}</a></dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-600">Email</dt>
                            <dd class="col-span-2 text-ink"><a href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}" class="break-all font-semibold text-brand-navy underline underline-offset-4">{{ \App\Data\CorporateProfile::EMAIL }}</a></dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 py-4">
                            <dt class="text-slate-600">Postal address</dt>
                            <dd class="col-span-2 text-ink">{{ \App\Data\CorporateProfile::ADDRESS }}</dd>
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
