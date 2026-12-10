<x-layouts.app
    :title="($fromBooking ? 'Thank you, we\'ve received your request' : 'Thank you, we\'ve received your message').' | Das Kapital'"
    robots="noindex, nofollow"
>
    {{-- Centred, with a large check in a tint square and the links as buttons. --}}
    <section class="status-page bg-white py-20 sm:py-28">
        <div class="mx-auto max-w-2xl px-6 text-center">
            <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-brand-tint-strong" aria-hidden="true">
                <x-icon name="check" class="h-10 w-10 text-brand-accent" />
            </span>

            @if($fromBooking)
                <h1 class="mt-8 type-page-h1">Thank you, we've received your request</h1>
                <p class="mt-5 type-lead text-slate-600">
                    We'll contact you as soon as possible to arrange your assessment. If it's urgent, call <a href="tel:+67575388212" class="whitespace-nowrap font-semibold text-brand-primary underline underline-offset-2">+675 7538 8212</a>.
                </p>
            @else
                <h1 class="mt-8 type-page-h1">Thank you, we've received your message</h1>
                <p class="mt-5 type-lead text-slate-600">
                    We'll get back to you as soon as possible. If it's urgent, call <a href="tel:+67575388212" class="whitespace-nowrap font-semibold text-brand-primary underline underline-offset-2">+675 7538 8212</a>.
                </p>
            @endif

            <div class="mt-10 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex h-12 items-center rounded-lg bg-brand-primary px-6 text-base font-semibold text-white transition-colors hover:bg-brand-primary-dark">Back to home</a>
                <a href="{{ route('insights.index') }}" class="inline-flex h-12 items-center rounded-lg border border-rule bg-white px-6 text-base font-semibold text-brand-primary transition-colors hover:border-brand-primary-dark hover:text-brand-primary-dark">Read our latest insights</a>
            </div>
        </div>
    </section>
</x-layouts.app>
