<x-layouts.app
    title="We can't find that page | Das Kapital"
    robots="noindex, nofollow"
>
    {{-- Centred, with a large search icon in a tint square and the links as buttons. --}}
    <section class="status-page bg-white py-20 sm:py-28">
        <div class="mx-auto max-w-2xl px-6 text-center">
            <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-brand-teal/12" aria-hidden="true">
                <x-icon name="search" class="h-10 w-10 text-brand-teal-deep" />
            </span>

            <h1 class="mt-8 type-page-h1">We can't find that page</h1>
            <p class="mt-5 type-lead text-slate-600">The page may have moved or no longer exists.</p>

            <div class="mt-10 flex flex-wrap justify-center gap-3">
                <a href="{{ route('book-assessment') }}" data-quick-booking class="inline-flex h-12 items-center rounded-lg bg-brand-navy px-6 text-base font-semibold text-white transition-colors hover:bg-brand-navy-dark">Book a free assessment</a>
                <a href="{{ route('home') }}" class="inline-flex h-12 items-center rounded-lg border border-rule bg-white px-6 text-base font-semibold text-brand-navy transition-colors hover:border-brand-teal-deep hover:text-brand-teal-deep">Home</a>
                <a href="{{ route('services.index') }}" class="inline-flex h-12 items-center rounded-lg border border-rule bg-white px-6 text-base font-semibold text-brand-navy transition-colors hover:border-brand-teal-deep hover:text-brand-teal-deep">Services</a>
                <a href="{{ route('contact') }}" class="inline-flex h-12 items-center rounded-lg border border-rule bg-white px-6 text-base font-semibold text-brand-navy transition-colors hover:border-brand-teal-deep hover:text-brand-teal-deep">Contact</a>
            </div>
        </div>
    </section>
</x-layouts.app>
