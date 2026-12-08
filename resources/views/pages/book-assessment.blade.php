<x-layouts.app
    title="Book a free assessment | Das Kapital"
    description="Tell us about your business and we'll review where your books stand and what it would take to get them current."
    :canonical="route('book-assessment')"
>
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <h1 class="type-h1">Book a free bookkeeping assessment</h1>
            <p class="mt-4 type-lead text-slate-600">
                Tell us a little about your business. We'll review where your books stand and what it would take to get them current, with no obligation.
            </p>

            <div class="mt-10">
                <livewire:book-assessment />
            </div>
        </div>
    </section>
</x-layouts.app>
