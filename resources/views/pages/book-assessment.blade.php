<x-layouts.app
    title="Book a free assessment | Das Kapital"
    description="Tell us about your business and we'll review where your books stand and what it would take to get them current."
    :canonical="route('book-assessment')"
>
    <x-page-header
        title="Book a free bookkeeping assessment"
        intro="Tell us a little about your business. We'll review where your books stand and what it would take to get them current, with no obligation."
        :crumbs="[['label' => 'Book a free assessment']]"
    />

    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-2xl px-6">
            <livewire:book-assessment />
        </div>
    </section>
</x-layouts.app>
