{{--
    Industries as photo tiles linking to each industry page.
    Photos come from App\Support\IndustryPhoto::tile(): <slug>.webp in public/images/industries first;
    without it, retail and professional use their current photo; the others are a solid primary tile.
    From lg an eighth tile fills the empty slot with a call to book; below lg it is hidden.
    Below 640px the tiles sit two per row, 180px tall.
    withFocus: each industry's focus line sits under its tile (the Industries page).
    Names never break at a hyphen: each hyphenated word ("not-for-profits", "Start-ups") is kept on one line.
    small: a row of small tiles with no booking tile (Other industries on an industry page):
        two per row below sm, three from sm, six from lg; 4:3 tiles.
--}}
@props(['sectors', 'withFocus' => false, 'small' => false])

@php
    $tiles = array_map(function (array $sector) {
        $photo = \App\Support\IndustryPhoto::tile($sector);

        return [
            'name' => $sector['shortName'] ?? $sector['name'],
            'focus' => $sector['description'] ?? '',
            'url' => route('sectors.show', $sector['slug']),
            'photo' => $photo['src'] ?? null,
            'alt' => $photo['alt'] ?? '',
            'width' => $photo['width'] ?? null,
            'height' => $photo['height'] ?? null,
        ];
    }, $sectors);
@endphp

<ul @class(['grid grid-cols-2 gap-4', 'lg:grid-cols-4' => ! $small, 'industry-tiles-small sm:grid-cols-3 lg:grid-cols-6' => $small])>
    @foreach($tiles as $tile)
        <li>
            <a
                href="{{ $tile['url'] }}"
                @class([
                    'industry-tile group relative flex h-[180px] items-end overflow-hidden rounded-lg bg-brand-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary sm:h-auto sm:aspect-[4/5]' => ! $small,
                    'industry-tile group relative flex aspect-[4/3] items-end overflow-hidden rounded-lg bg-brand-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary' => $small,
                ])
            >
                @if($tile['photo'])
                    <img
                        src="{{ asset($tile['photo']) }}"
                        alt="{{ $tile['alt'] }}"
                        width="{{ $tile['width'] }}"
                        height="{{ $tile['height'] }}"
                        loading="lazy"
                        decoding="async"
                        class="absolute inset-0 h-full w-full object-cover"
                    >
                    {{-- The one gradient on the site: primary-dark at the bottom so the name stays legible. --}}
                    <span class="absolute inset-x-0 bottom-0 h-2/3 bg-linear-to-t from-brand-footer/90 to-transparent" aria-hidden="true"></span>
                @endif
                <span @class(['relative leading-snug font-semibold text-white underline-offset-4 group-hover:underline', 'p-4 text-base' => ! $small, 'p-3 text-sm' => $small])>{!! preg_replace('/(\S+-\S+)/', '<span class="whitespace-nowrap">$1</span>', e($tile['name'])) !!}</span>
            </a>
            @if($withFocus)
                <p class="industry-focus mt-3 text-sm text-slate-600">{{ $tile['focus'] }}</p>
            @endif
        </li>
    @endforeach
    @unless($small)
    <li class="industry-cta hidden lg:block">
        <div class="flex aspect-[4/5] flex-col justify-between rounded-lg bg-brand-primary p-3 xl:p-4">
            <p class="font-heading text-xl leading-[1.1] font-semibold tracking-tight text-white">Not sure where you fit?</p>
            <a
                href="{{ route('book-assessment') }}" data-quick-booking
                class="inline-flex min-h-12 items-center justify-center rounded-lg bg-white px-3 py-2 text-center text-base leading-tight font-semibold text-brand-primary transition-colors hover:bg-brand-tint-strong"
            >
                Book a free assessment
            </a>
        </div>
    </li>
    @endunless
</ul>
