{{-- Closing call to action at the foot of a page. --}}
@props(['heading' => null, 'text' => null])

<section class="border-t border-rule py-14 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if($heading)
            <h2 class="font-serif text-3xl font-medium tracking-tight sm:text-4xl">{{ $heading }}</h2>
        @endif
        @if($text)
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-slate-600">{{ \App\Support\Copy::mark($text) }}</p>
        @endif
        <a href="{{ route('book-assessment') }}" @class(['inline-flex items-center rounded-lg bg-brand-navy px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-navy-dark', 'mt-8' => $heading || $text])>
            Book a free assessment
        </a>
        {{ $slot }}
    </div>
</section>
