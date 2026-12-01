@props([
    'webp',
    'fallback',
    'alt',
    'width' => 1000,
    'height' => 667,
    'class' => '',
    'priority' => false,
    'lazy' => true,
])

<picture>
    <source srcset="{{ asset($webp) }}" type="image/webp">
    <img
        src="{{ asset($fallback) }}"
        alt="{{ $alt }}"
        width="{{ $width }}"
        height="{{ $height }}"
        @if($priority)
            fetchpriority="high"
            loading="eager"
            decoding="sync"
        @elseif($lazy)
            loading="lazy"
            decoding="async"
        @else
            decoding="async"
        @endif
        {{ $attributes->merge(['class' => $class]) }}
    >
</picture>
