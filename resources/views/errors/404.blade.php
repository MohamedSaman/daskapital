<x-layouts.app
    title="We can't find that page | Das Kapital"
    robots="noindex, nofollow"
>
    <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <h1 class="type-h1">We can't find that page</h1>
            <p class="mt-4 type-lead text-slate-600">The page may have moved or no longer exists.</p>

            <p class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold">
                <a href="{{ route('home') }}" class="text-brand-teal-deep underline underline-offset-4">Home</a>
                <a href="{{ route('services.index') }}" class="text-brand-teal-deep underline underline-offset-4">Services</a>
                <a href="{{ route('contact') }}" class="text-brand-teal-deep underline underline-offset-4">Contact</a>
            </p>

            <a href="{{ route('book-assessment') }}" data-quick-booking class="mt-8 inline-flex h-12 items-center rounded-lg bg-brand-navy px-6 text-base font-semibold text-white transition-colors hover:bg-brand-navy-dark">
                Book a free assessment
            </a>
        </div>
    </section>
</x-layouts.app>
