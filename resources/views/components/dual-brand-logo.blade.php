@props([
    'compact' => false,
    'forceLight' => false,
    'showCorporateMark' => true,
])

<div class="flex flex-wrap items-center gap-3.5 sm:gap-4 select-none">
    @if($showCorporateMark)
        {{-- Left Logo: Exact [DAS | KAPITAL] boxed geometric lockup --}}
        <div
            @class([
                'inline-flex items-stretch border-[1.5px] transition-colors shrink-0',
                'border-black bg-white' => $forceLight,
                'border-black bg-white dark:border-zinc-200 dark:bg-zinc-950' => ! $forceLight,
            ])
            aria-label="DAS KAPITAL Logo"
        >
            <div
                @class([
                    'flex items-center justify-center px-2.5 py-1.5 sm:px-3 sm:py-2 font-semibold tracking-[0.14em] text-xs sm:text-sm',
                    'bg-black text-white' => $forceLight,
                    'bg-black text-white dark:bg-zinc-100 dark:text-zinc-950' => ! $forceLight,
                ])
            >
                DAS
            </div>
            <div
                @class([
                    'flex items-center justify-center px-2.5 py-1.5 sm:px-3.5 sm:py-2 font-semibold tracking-[0.08em] text-xs sm:text-sm',
                    'text-black' => $forceLight,
                    'text-black dark:text-white' => ! $forceLight,
                ])
            >
                KAPITAL
            </div>
        </div>
    @endif

    {{-- Right Logo: Kapital PNG — CLOUD BOOKKEEPING • AI-AIDED ANALYTICS --}}
    @unless($compact)
        <div class="flex flex-col leading-none whitespace-nowrap">
            <div class="flex items-baseline gap-1.5 text-lg sm:text-[21px] font-semibold tracking-tight">
                <span @class([
                    'text-brand-navy' => $forceLight,
                    'text-brand-navy dark:text-sky-300' => ! $forceLight,
                ])>Kapital</span>
                <span @class([
                    'text-brand-teal' => $forceLight,
                    'text-brand-teal dark:text-teal-400' => ! $forceLight,
                ])>PNG</span>
            </div>
            <span @class([
                'mt-1 text-[8.5px] sm:text-[9.5px] font-medium uppercase tracking-[0.18em]',
                'text-slate-500' => $forceLight,
                'text-slate-500 dark:text-zinc-400' => ! $forceLight,
            ])>
                CLOUD BOOKKEEPING &bull; AI-AIDED ANALYTICS
            </span>
        </div>
    @endunless
</div>
