<x-layouts.app
    title="Book a free assessment | Das Kapital"
    description="Tell us about your business and we'll review where your books stand and what it would take to get them current."
    :canonical="route('book-assessment')"
>
    {{-- Two columns inside the header: intro and note on the left, the form card on the right. --}}
    <x-page-header
        title="Book a free bookkeeping assessment"
        intro="Tell us a little about your business. We'll review where your books stand and what it would take to get them current, with no obligation."
        :crumbs="[['label' => 'Book a free assessment']]"
    >
        <p class="booking-note mt-8 flex items-start gap-3 border-t border-rule pt-6 text-base text-ink">
            <x-icon name="phone" class="mt-0.5 h-5 w-5 shrink-0 text-brand-teal-deep" />
            <span>We'll contact you as soon as possible to arrange a time.</span>
        </p>

        <x-slot:aside>
            <livewire:book-assessment />
        </x-slot:aside>
    </x-page-header>
</x-layouts.app>
