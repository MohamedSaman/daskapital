{{-- "How we work with you": the five numbered step names in a row (stacked below lg), with a link to /how-we-work. --}}
@props(['steps', 'tone' => 'page'])

<section @class(['steps-strip py-14 sm:py-20', 'bg-page' => $tone === 'page', 'bg-white' => $tone === 'white'])>
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="flex flex-wrap items-baseline justify-between gap-4">
            <h2 class="type-h2">How we work with you</h2>
            <a href="{{ route('process') }}" class="text-sm font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-primary-dark">See how we work</a>
        </div>
        <ol class="mt-10 grid grid-cols-1 border-t border-rule sm:grid-cols-2 lg:grid-cols-5">
            @foreach($steps as $index => $step)
                <li class="flex items-baseline gap-4 border-b border-rule py-5 sm:pr-6 lg:block lg:border-b-0 lg:py-6">
                    <span class="font-heading text-4xl leading-none font-semibold text-brand-primary">{{ $index + 1 }}</span>
                    <span class="text-lg leading-snug font-semibold text-ink hyphens-none lg:mt-4 lg:block">{{ $step['title'] }}</span>
                </li>
            @endforeach
        </ol>
    </div>
</section>
