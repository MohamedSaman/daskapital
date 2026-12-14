{{-- Das Kapital Limited logo, inlined from public/images/logo-das-kapital.svg (sky blue, white DAS letters).
     "light" inlines logo-das-kapital-footer.svg instead (white, DAS letters in footer blue) for the footer.
     Both files carry fixed fills, built by scripts/build-logo-svg.py.
     Header: 32px tall on mobile and 40px from 640px. Footer: 40px. --}}
@props(['light' => false])

@php
    $class = $light ? 'block h-10 w-auto' : 'block h-8 w-auto sm:h-10';
    $file = $light ? 'images/logo-das-kapital-footer.svg' : 'images/logo-das-kapital.svg';
    $svg = file_get_contents(public_path($file));
    $svg = preg_replace('/<title>.*?<\/title>/s', '', $svg);
    // width and height come from the viewBox, so the intrinsic ratio is exactly the frame's 29:8 and the
    // logo is a whole 116px or 145px wide at 32px or 40px tall (see scripts/build-logo-svg.py).
    preg_match('/viewBox="0 0 ([\d.]+) ([\d.]+)"/', $svg, $box);
    $svg = preg_replace('/^<svg /', '<svg class="'.$class.'" width="'.$box[1].'" height="'.$box[2].'" role="img" aria-label="Das Kapital Limited" ', trim($svg), 1);
@endphp

{!! $svg !!}
