<x-layouts.app
    title="Privacy policy | Kapital PNG"
    description="How Kapital PNG, a service of Das Kapital Limited, collects and uses the details you send through this website."
    :canonical="route('privacy-policy')"
>
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <p class="text-sm">{{ \App\Support\Copy::mark('[To confirm: draft for Das Kapital Limited to review with its own adviser before launch]') }}</p>

            <h1 class="mt-6 font-serif text-4xl font-medium tracking-tight sm:text-5xl">Privacy policy</h1>
            <p class="mt-3 text-sm text-slate-600">Last updated: {{ \App\Support\Copy::mark('[To confirm: date]') }}</p>

            <div class="mt-10 space-y-5 text-base leading-relaxed text-slate-700">
                <p><strong class="text-slate-900">Who we are.</strong> This website is run by Das Kapital Limited, P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea, trading as Kapital PNG.</p>
                <p><strong class="text-slate-900">What we collect.</strong> When you send a form we collect your name, business name, email, phone number, your message and your IP address. We also collect anonymous usage data through Google Analytics. {{ \App\Support\Copy::mark('[To confirm: Google Analytics will be added at launch]') }}</p>
                <p><strong class="text-slate-900">Why we collect it.</strong> To reply to your enquiry, to provide our services, to protect the site from spam, and to understand how the site is used.</p>
                <p><strong class="text-slate-900">Who we share it with.</strong> The companies that host this website and send our email, and Google Analytics. We do not sell your information.</p>
                <p><strong class="text-slate-900">How long we keep it.</strong> {{ \App\Support\Copy::mark('[To confirm: retention period]') }}</p>
                <p><strong class="text-slate-900">Your choices.</strong> You can ask to see, correct or delete the information we hold about you by contacting us.</p>
                <p><strong class="text-slate-900">Cookies.</strong> The site uses a session cookie so forms work, and analytics cookies to measure visits.</p>
                <p><strong class="text-slate-900">Contact.</strong> {{ \App\Support\Copy::mark('[To confirm: business email on daskapitalpng.com]') }} or <a href="tel:+67575388212" class="underline underline-offset-2">+675 7538 8212</a>.</p>
            </div>
        </div>
    </section>
</x-layouts.app>
