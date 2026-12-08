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

    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-2xl px-6">
            <div class="space-y-5 text-base text-ink">
                <p><strong class="text-ink">Who we are.</strong> This website is run by Das Kapital Limited, P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea.</p>
                <p><strong class="text-ink">What we collect.</strong> When you send a form we collect your name, business name, email, phone number, your message and your IP address.</p>
                <p><strong class="text-ink">Why we collect it.</strong> To reply to your enquiry, to provide our services and to protect the site from spam.</p>
                <p><strong class="text-ink">Who we share it with.</strong> The companies that host this website and send our email. We do not sell your information.</p>
                <p><strong class="text-ink">Your choices.</strong> You can ask to see, correct or delete the information we hold about you by contacting us.</p>
                <p><strong class="text-ink">Cookies.</strong> The site uses a session cookie so forms work.</p>
                <p><strong class="text-ink">Contact.</strong> <a href="mailto:{{ \App\Data\CorporateProfile::EMAIL }}" class="underline underline-offset-2">{{ \App\Data\CorporateProfile::EMAIL }}</a> or <a href="tel:+67575388212" class="underline underline-offset-2">+675 7538 8212</a>.</p>
            </div>
        </div>
    </section>
</x-layouts.app>
