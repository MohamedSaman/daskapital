{{-- Das Kapital Limited logo, inlined from public/images/logo-das-kapital.svg so it takes the text colour
     (fill="currentColor"; the DAS letters are holes, so the background shows through them).
     Header: black, 32px tall on mobile and 40px from 640px. "light": white for the navy footer, 40px. --}}
@props(['light' => false])

@php
    $class = $light ? 'block h-10 w-auto text-white' : 'block h-8 w-auto text-black sm:h-10';
    $svg = file_get_contents(public_path('images/logo-das-kapital.svg'));
    $svg = preg_replace('/<title>.*?<\/title>/s', '', $svg);
    $svg = preg_replace('/^<svg /', '<svg class="'.$class.'" width="342" height="94" role="img" aria-label="Das Kapital Limited" ', trim($svg), 1);
@endphp

{!! $svg !!}
