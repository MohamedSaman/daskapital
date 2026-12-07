<x-layouts.app
    :title="($fromBooking ? 'Thank you, we\'ve received your request' : 'Thank you, we\'ve received your message').' | Kapital PNG'"
    robots="noindex, nofollow"
>
    <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            @if($fromBooking)
                <h1 class="font-serif text-4xl font-medium tracking-tight sm:text-5xl">Thank you, we've received your request</h1>
                <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                    We'll contact you within {{ \App\Support\Copy::mark('[To confirm: reply time]') }} to arrange your assessment. If it's urgent, call <a href="tel:+67575388212" class="font-semibold text-brand-navy underline underline-offset-2">+675 7538 8212</a>.
                </p>
            @else
                <h1 class="font-serif text-4xl font-medium tracking-tight sm:text-5xl">Thank you, we've received your message</h1>
                <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                    We'll reply within {{ \App\Support\Copy::mark('[To confirm: reply time]') }}. If it's urgent, call <a href="tel:+67575388212" class="font-semibold text-brand-navy underline underline-offset-2">+675 7538 8212</a>.
                </p>
            @endif

            <p class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold">
                <a href="{{ route('home') }}" class="text-brand-teal-deep underline underline-offset-4">Back to home</a>
                <a href="{{ route('insights.index') }}" class="text-brand-teal-deep underline underline-offset-4">Read our latest insights</a>
            </p>
        </div>
    </section>
</x-layouts.app>
