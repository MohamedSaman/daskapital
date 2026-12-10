{{--
    Inner page header: light tint band with small breadcrumbs, H1 (40px, 52px from lg) and the intro as lead text.
    $crumbs: [['label' => ..., 'url' => ...|null], ...] after Home.
    Optional photo on the right: 16px radius, 400px tall from lg; below lg it stacks under the text at 240px.
      $photo is a path under public/; $photoFallback (jpg) adds a <picture> source pair.
    Slots: $above (e.g. an icon square, above the H1), $meta (a line straight under the H1), $actions (buttons under the intro),
      $aside (right column content in place of a photo, e.g. a form card), default slot (extra lines under the intro).
--}}
@props([
    'title',
    'intro' => null,
    'crumbs' => [],
    'photo' => null,
    'photoFallback' => null,
    'photoAlt' => '',
    'photoWidth' => 1200,
    'photoHeight' => 800,
])

@php
    $hasAside = isset($aside) && trim((string) $aside) !== '';
    $twoColumns = $photo || $hasAside;
    $photoClass = 'page-header-photo h-[240px] w-full rounded-2xl object-cover lg:h-[400px]';
@endphp

<section class="page-header bg-brand-tint py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div @class(['grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12' => $twoColumns, 'lg:items-center' => $photo])>
            <div @class(['lg:col-span-7' => $twoColumns, 'max-w-3xl' => ! $twoColumns])>
                <nav aria-label="Breadcrumb" class="text-sm text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-brand-primary">Home</a>
                    @foreach($crumbs as $crumb)
                        <span class="mx-1.5" aria-hidden="true">/</span>
                        @if($crumb['url'] ?? null)
                            <a href="{{ $crumb['url'] }}" class="hover:text-brand-primary">{{ $crumb['label'] }}</a>
                        @else
                            <span aria-current="page" class="text-ink">{{ $crumb['label'] }}</span>
                        @endif
                    @endforeach
                </nav>

                @isset($above)
                    <div class="mt-8">{{ $above }}</div>
                @endisset

                <h1 @class(['type-page-h1 text-brand-primary', 'mt-6' => ! isset($above), 'mt-5' => isset($above)])>{{ $title }}</h1>

                {{ $meta ?? '' }}

                @if($intro)
                    <p class="mt-5 max-w-2xl type-lead text-slate-600">{{ $intro }}</p>
                @endif

                {{ $slot }}

                @isset($actions)
                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">{{ $actions }}</div>
                @endisset
            </div>

            @if($photo)
                <div class="lg:col-span-5">
                    @if($photoFallback)
                        <x-picture :webp="$photo" :fallback="$photoFallback" :alt="$photoAlt" :width="$photoWidth" :height="$photoHeight" :priority="true" :class="$photoClass" />
                    @else
                        <img src="{{ asset($photo) }}" alt="{{ $photoAlt }}" width="{{ $photoWidth }}" height="{{ $photoHeight }}" fetchpriority="high" loading="eager" decoding="sync" class="{{ $photoClass }}">
                    @endif
                </div>
            @elseif($hasAside)
                <div class="lg:col-span-5">{{ $aside }}</div>
            @endif
        </div>
    </div>
</section>
