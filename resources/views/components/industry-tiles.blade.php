{{--
    Industries as photo tiles linking to each industry page.
    Each tile looks for <slug>.webp in config('daskapital.industry_images_path')
    (public/images/industries) first. Without it,
    retail and professional use their current photo; the other five are a solid navy tile.
--}}
@props(['sectors'])

@php
    // Current photos kept as the fallback, with alt text describing what they show.
    $currentPhotos = [
        'retail' => 'A shop assistant taking a card payment at a point-of-sale terminal',
        'professional' => 'An empty modern office corridor with glass-walled rooms',
    ];

    // Alt text for the photos in public/images/industries/, keyed by industry.
    $industryPhotos = [
        'retail' => "Shop owner checking the day's sales on a tablet behind the counter",
        'import-export' => 'Logistics manager with a tablet at a container port',
        'professional' => 'Consultant meeting a client in a small office',
        'hospitality' => 'Guesthouse manager at the reception desk with a laptop',
        'ngos' => 'Two staff members reviewing a project budget on a laptop',
        'agriculture' => 'Coffee cooperative manager with a tablet among coffee plants',
        'startups' => 'Founder working on a laptop in a co-working space',
    ];

    $industryDir = rtrim((string) config('daskapital.industry_images_path', public_path('images/industries')), '/');

    $tiles = array_map(function (array $sector) use ($currentPhotos, $industryPhotos, $industryDir) {
        $customFile = $industryDir.'/'.$sector['slug'].'.webp';
        $photo = null;
        $file = null;
        $alt = '';

        if (is_file($customFile)) {
            $photo = 'images/industries/'.$sector['slug'].'.webp';
            $file = $customFile;
            $alt = $industryPhotos[$sector['id'] ?? ''] ?? ($sector['shortName'] ?? $sector['name']);
        } elseif (isset($currentPhotos[$sector['id'] ?? '']) && ! empty($sector['image']) && is_file(public_path(ltrim($sector['image'], '/')))) {
            $photo = ltrim($sector['image'], '/');
            $file = public_path($photo);
            $alt = $currentPhotos[$sector['id']];
        }

        [$width, $height] = $file ? (getimagesize($file) ?: [900, 600]) : [null, null];

        return [
            'name' => $sector['shortName'] ?? $sector['name'],
            'url' => route('sectors.show', $sector['slug']),
            'photo' => $photo,
            'alt' => $alt,
            'width' => $width,
            'height' => $height,
        ];
    }, $sectors);
@endphp

<ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach($tiles as $tile)
        <li>
            <a
                href="{{ $tile['url'] }}"
                class="industry-tile group relative flex aspect-[3/2] items-end overflow-hidden rounded-lg bg-brand-navy focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-teal-deep sm:aspect-[4/5]"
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
                    {{-- The one gradient on the site: navy at the bottom so the name stays legible. --}}
                    <span class="absolute inset-x-0 bottom-0 h-2/3 bg-linear-to-t from-brand-navy/90 to-transparent" aria-hidden="true"></span>
                @endif
                <span class="relative p-4 text-base leading-snug font-semibold text-white underline-offset-4 group-hover:underline">{{ $tile['name'] }}</span>
            </a>
        </li>
    @endforeach
</ul>
