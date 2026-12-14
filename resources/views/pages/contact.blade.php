<x-layouts.app
    title="Contact us | Das Kapital"
    description="Call, WhatsApp or email Das Kapital Limited in Port Moresby about bookkeeping, cloud accounting and financial reporting."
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

    <x-page-header
        title="Contact us"
        intro="Call us, send a WhatsApp message, or use the form and we'll get back to you as soon as possible."
        :crumbs="[['label' => 'Contact']]"
    />

    <section id="contact-details" class="bg-white py-14 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
            {{-- Details first: on the left from lg, above the form on mobile --}}
            <div class="lg:col-span-5">
                <dl class="divide-y divide-rule border-y border-rule">
                    @foreach([
                        ['phone', 'Phone', \App\Data\CorporateProfile::PHONE, \App\Data\CorporateProfile::PHONE_URI],
                        ['message-circle', 'WhatsApp', \App\Data\CorporateProfile::PHONE, 'https://wa.me/67575388212'],
                        ['mail', 'Email', \App\Data\CorporateProfile::EMAIL, 'mailto:'.\App\Data\CorporateProfile::EMAIL],
                        ['map-pin', 'Postal address', \App\Data\CorporateProfile::ADDRESS, null],
                    ] as [$icon, $label, $value, $href])
                        <div class="contact-row flex items-start gap-4 py-5">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-brand-tint-strong" aria-hidden="true">
                                <x-icon :name="$icon" class="h-6 w-6 text-brand-accent" />
                            </span>
                            <div class="min-w-0">
                                <dt class="text-sm text-slate-600">{{ $label }}</dt>
                                <dd class="mt-1 text-base text-ink">
                                    @if($href)
                                        <a href="{{ $href }}" class="break-all font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-primary-dark">{{ $value }}</a>
                                    @else
                                        {{ $value }}
                                    @endif
                                </dd>
                            </div>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="lg:col-span-7">
                <livewire:contact-form />
            </div>
        </div>
    </section>
</x-layouts.app>
