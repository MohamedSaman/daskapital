{{-- Temporary text logo until the client supplies a Das Kapital Limited logo. In the header the tagline hides below 640px so the bar stays one line high.
     "light" is the white version for the navy footer: name only, no tagline. --}}
@props(['header' => false, 'light' => false])

<span class="flex flex-col whitespace-nowrap leading-none select-none">
    <span class="font-heading text-[22px] font-semibold tracking-tight {{ $light ? 'text-white' : 'text-brand-navy' }} sm:text-2xl">Das Kapital</span>
    @unless($light)
        <span @class(['mt-1 text-xs text-slate-600', 'hidden sm:block' => $header])>Cloud bookkeeping and AI-aided analytics</span>
    @endunless
</span>
