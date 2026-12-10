{{--
    Industries as photo tiles linking to each industry page.
    Photos come from App\Support\IndustryPhoto::tile(): <slug>.webp in public/images/industries first;
    without it, retail and professional use their current photo; the others are a solid primary tile.
    Below 640px the tiles sit two per row, 180px tall.
    withFocus: each industry's focus line sits under its tile (the Industries page).
    Eight industries: two per row below lg, four from lg (4 x 2). No booking tile.
    Names never break at a hyphen: each hyphenated word ("not-for-profits", "resource-sector") is kept on one line.
    small: smaller tiles (Industries we work with on an industry page, the seven others):
        two per row below sm, three from sm, four from lg; 4:3 tiles.
--}}
@props(['sectors', 'withFocus' => false, 'small' => false])

@php
    $tiles = array_map(function (array $sector) {
        $photo = \App\Support\IndustryPhoto::tile($sector);

        return [
            'name' => $sector['shortName'] ?? $sector['name'],
            'focus' => $sector['focusLine'] ?? '',
            'url' => route('sectors.show', $sector['slug']),
            'photo' => $photo['src'] ?? null,
            'alt' => $photo['alt'] ?? '',
            'width' => $photo['width'] ?? null,
            'height' => $photo['height'] ?? null,
        ];
    }, $sectors);
@endphp

<ul @class(['grid grid-cols-2 gap-4', 'lg:grid-cols-4' => ! $small, 'industry-tiles-small sm:grid-cols-3 lg:grid-cols-4' => $small])>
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
</ul>
