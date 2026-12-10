{{-- Closing call to action at the foot of a page. $tone: white (default) or page, to keep sections alternating. --}}
@props(['heading' => null, 'text' => null, 'tone' => 'white'])

<section @class(['closing-cta border-t border-rule py-14 sm:py-16', 'bg-white' => $tone === 'white', 'bg-page' => $tone === 'page'])>
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        @if($heading)
            <h2 class="type-h2">{{ $heading }}</h2>
        @endif
        @if($text)
            <p class="mt-4 type-lead text-slate-600">{{ $text }}</p>
        @endif
        <a href="{{ route('book-assessment') }}" data-quick-booking @class(['inline-flex h-12 items-center rounded-lg bg-brand-primary px-6 text-base font-semibold text-white transition-colors hover:bg-brand-primary-dark', 'mt-8' => $heading || $text])>
            Book a free assessment
        </a>
        {{ $slot }}
    </div>
</section>
