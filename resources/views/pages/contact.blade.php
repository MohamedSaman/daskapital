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

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-teal-deep">Home</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-900">Contact</span>
            </nav>

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-5 space-y-6">
                    <div>
                        <h1 class="font-serif text-4xl font-medium tracking-tight">
                            Talk to DAS KAPITAL LIMITED
                        </h1>
                        <p class="mt-3 text-base text-slate-600">
                            Ready to move your bookkeeping to Xero and put AI-aided insight behind your numbers? Contact our team today.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl border border-rule bg-white p-5">
                            <div class="flex items-start gap-3.5">
                                <x-icon name="map-pin" class="mt-0.5 h-5 w-5 text-brand-teal" />
                                <div>
                                    <h2 class="text-xs font-semibold text-brand-navy">Office Address</h2>
                                    <p class="mt-1 text-sm text-slate-600">{{ \App\Data\CorporateProfile::ADDRESS }}</p>
                                </div>
                            </div>
                        </div>

                        <a href="{{ \App\Data\CorporateProfile::PHONE_URI }}" class="block rounded-2xl border border-rule bg-white p-5 transition-colors hover:border-brand-teal">
                            <div class="flex items-start gap-3.5">
                                <x-icon name="phone" class="mt-0.5 h-5 w-5 text-brand-teal" />
                                <div>
                                    <h2 class="text-xs font-semibold text-brand-navy">Phone</h2>
                                    <p class="mt-1 text-base font-semibold">{{ \App\Data\CorporateProfile::PHONE }}</p>
                                </div>
                            </div>
                        </a>

                        <a href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}" class="block rounded-2xl border border-rule bg-white p-5 transition-colors hover:border-brand-teal">
                            <div class="flex items-start gap-3.5">
                                <x-icon name="mail" class="mt-0.5 h-5 w-5 text-brand-teal" />
                                <div>
                                    <h2 class="text-xs font-semibold text-brand-navy">Email</h2>
                                    <p class="mt-1 text-base font-semibold break-all">{{ \App\Data\CorporateProfile::EMAIL }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <livewire:contact-form />
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
