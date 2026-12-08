{{-- Das Kapital Limited logo, PNGs at 2x the 36px display height (296x72).
     Header: black logo, 28px tall on mobile and 36px from 640px, with the tagline to its right (hidden below 640px).
     "light" is the white version for the navy footer: 36px, no tagline. --}}
@props(['header' => false, 'light' => false])

@if($light)
    <img src="{{ asset('images/logo-das-kapital-light.png') }}" alt="Das Kapital Limited" width="148" height="36" class="block h-9 w-auto">
@else
    <span class="flex items-center gap-4 whitespace-nowrap select-none">
        <img src="{{ asset('images/logo-das-kapital.png') }}" alt="Das Kapital Limited" width="148" height="36" class="block h-7 w-auto sm:h-9">
        @if($header)
            <span class="hidden text-sm text-slate-600 sm:block">Cloud bookkeeping and AI-aided analytics</span>
        @endif
    </span>
@endif
