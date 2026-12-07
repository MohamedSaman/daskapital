{{-- Brand lockup. Kapital PNG leads; the Das Kapital Limited mark appears only where showCorporateMark is on (the footer). --}}
@props(['showCorporateMark' => true])

<div class="flex flex-wrap items-center gap-3.5 sm:gap-4 select-none">
    @if($showCorporateMark)
        <div class="inline-flex shrink-0 items-stretch border-[1.5px] border-black bg-white" role="img" aria-label="Das Kapital Limited">
            <div class="flex items-center justify-center bg-black px-2.5 py-1.5 text-xs font-semibold text-white sm:px-3 sm:py-2 sm:text-sm" aria-hidden="true">DAS</div>
            <div class="flex items-center justify-center px-2.5 py-1.5 text-xs font-semibold text-black sm:px-3.5 sm:py-2 sm:text-sm" aria-hidden="true">KAPITAL</div>
        </div>
    @endif

    <span class="flex items-baseline gap-1.5 whitespace-nowrap text-lg font-semibold leading-none tracking-tight sm:text-[21px]">
        <span class="text-brand-navy">Kapital</span>
        <span class="text-brand-teal-deep">PNG</span>
    </span>
</div>
