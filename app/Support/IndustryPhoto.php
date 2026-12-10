<?php

namespace App\Support;

/**
 * Which photo an industry shows, shared by the industry tiles and the
 * industry page header so the two never disagree.
 *
 * 1. <slug>.webp in config('daskapital.industry_images_path')
 *    (public/images/industries) takes precedence.
 * 2. Retail and professional fall back to their current photo.
 * 3. Otherwise there is no tile photo (a primary tile).
 */
class IndustryPhoto
{
    /** Alt text for the photos in public/images/industries/, keyed by industry id. */
    private const NEW_PHOTO_ALT = [
        'retail' => "Shop owner checking the day's sales on a tablet behind the counter",
        'import-export' => 'Logistics manager with a tablet at a container port',
        'construction' => 'Site manager reviewing plans on a tablet at a construction site',
        'mining' => 'Supply manager with a tablet beside equipment at a mine site',
        'professional' => 'Consultant meeting a client in a small office',
        'hospitality' => 'Guesthouse manager at the reception desk with a laptop',
        'ngos' => 'Two staff members reviewing a project budget on a laptop',
        'agriculture' => 'Coffee cooperative manager with a tablet among coffee plants',
    ];

    /** Current photos kept as the tile fallback, with alt text describing what they show. */
    private const CURRENT_PHOTO_ALT = [
        'retail' => 'A shop assistant taking a card payment at a point-of-sale terminal',
        'professional' => 'An empty modern office corridor with glass-walled rooms',
    ];

    /**
     * The tile photo, or null for a primary tile.
     *
     * @param  array<string, mixed>  $sector
     * @return array{src: string, alt: string, width: int, height: int}|null
     */
    public static function tile(array $sector): ?array
    {
        $dir = rtrim((string) config('daskapital.industry_images_path', public_path('images/industries')), '/');
        $custom = $dir.'/'.$sector['slug'].'.webp';
        $id = $sector['id'] ?? '';

        if (is_file($custom)) {
            return self::describe('images/industries/'.$sector['slug'].'.webp', $custom, self::NEW_PHOTO_ALT[$id] ?? ($sector['shortName'] ?? $sector['name']));
        }

        if (isset(self::CURRENT_PHOTO_ALT[$id]) && ! empty($sector['image']) && is_file(public_path(ltrim($sector['image'], '/')))) {
            $src = ltrim($sector['image'], '/');

            return self::describe($src, public_path($src), self::CURRENT_PHOTO_ALT[$id]);
        }

        return null;
    }

    /**
     * The industry page header photo: the tile photo, else the industry's own photo.
     *
     * @param  array<string, mixed>  $sector
     * @return array{src: string, fallback: string|null, alt: string, width: int, height: int}|null
     */
    public static function header(array $sector): ?array
    {
        $tile = self::tile($sector);
        if ($tile) {
            $fallback = null;
            if (str_starts_with($tile['src'], 'images/sectors/') && ! empty($sector['fallbackImage'])) {
                $fallback = ltrim($sector['fallbackImage'], '/');
            }

            return $tile + ['fallback' => $fallback];
        }

        if (! empty($sector['image']) && is_file(public_path(ltrim($sector['image'], '/')))) {
            $src = ltrim($sector['image'], '/');

            return self::describe($src, public_path($src), $sector['name'].' in Papua New Guinea')
                + ['fallback' => ! empty($sector['fallbackImage']) ? ltrim($sector['fallbackImage'], '/') : null];
        }

        return null;
    }

    /**
     * @return array{src: string, alt: string, width: int, height: int}
     */
    private static function describe(string $src, string $file, string $alt): array
    {
        [$width, $height] = getimagesize($file) ?: [900, 600];

        return ['src' => $src, 'alt' => $alt, 'width' => $width, 'height' => $height];
    }
}
