<x-layouts.app
    title="Privacy policy | Das Kapital"
    description="How Das Kapital Limited collects and uses the details you send through this website."
    :canonical="route('privacy-policy')"
>
    <x-page-header
        title="Privacy policy"
        :crumbs="[['label' => 'Privacy policy']]"
    >
        <p class="mt-4 text-sm text-slate-600">Last updated: 8 December 2026</p>
    </x-page-header>

    {{-- 68ch reading column, one ruled section per topic. --}}
    <div class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="privacy-body max-w-[68ch] border-t border-rule text-base text-ink">
                <section class="privacy-section border-b border-rule py-6">
                    <h2 class="text-lg font-semibold text-ink">Who we are.</h2>
                    <p class="mt-2">This website is run by Das Kapital Limited, P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea.</p>
                </section>
                <section class="privacy-section border-b border-rule py-6">
                    <h2 class="text-lg font-semibold text-ink">What we collect.</h2>
                    <p class="mt-2">When you send a form we collect your name, business name, email, phone number, your message and your IP address.</p>
                </section>
                <section class="privacy-section border-b border-rule py-6">
                    <h2 class="text-lg font-semibold text-ink">Why we collect it.</h2>
                    <p class="mt-2">To reply to your enquiry, to provide our services and to protect the site from spam.</p>
                </section>
                <section class="privacy-section border-b border-rule py-6">
                    <h2 class="text-lg font-semibold text-ink">Who we share it with.</h2>
                    <p class="mt-2">The companies that host this website and send our email. We do not sell your information.</p>
                </section>
                <section class="privacy-section border-b border-rule py-6">
                    <h2 class="text-lg font-semibold text-ink">Your choices.</h2>
                    <p class="mt-2">You can ask to see, correct or delete the information we hold about you by contacting us.</p>
                </section>
                <section class="privacy-section border-b border-rule py-6">
                    <h2 class="text-lg font-semibold text-ink">Cookies.</h2>
                    <p class="mt-2">The site uses a session cookie so forms work.</p>
                </section>
                <section class="privacy-section border-b border-rule py-6">
                    <h2 class="text-lg font-semibold text-ink">Contact.</h2>
                    <p class="mt-2"><a href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}" class="underline underline-offset-2">{{ \App\Data\CorporateProfile::EMAIL }}</a> or <a href="tel:+67575388212" class="underline underline-offset-2">+675 7538 8212</a>.</p>
                </section>
            </div>
        </div>
    </div>
</x-layouts.app>
