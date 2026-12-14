<?php

namespace Tests\Feature;

use App\Data\CorporateProfile;
use App\Support\IndustryPhoto;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Industry photos are found by slug (public/images/industries/<slug>.webp), so a slug
 * change without renaming the file silently falls back to another photo (batch 15:
 * Professional services lost its photo this way). These tests pin each industry to its photo.
 */
class IndustryImagesTest extends TestCase
{
    use RefreshDatabase;

    /** The photo each industry must show, keyed by industry id. */
    private const PHOTOS = [
        'retail' => 'images/sectors/retail.webp',
        'import-export' => 'images/industries/import-export-businesses-png.webp',
        'construction' => 'images/industries/construction-contracting-png.webp',
        'mining' => 'images/industries/mining-resource-suppliers-png.webp',
        'professional' => 'images/industries/professional-services-png.webp',
        'hospitality' => 'images/industries/hospitality-tourism-operators-png.webp',
        'ngos' => 'images/industries/ngos-not-for-profit-png.webp',
        'agriculture' => 'images/industries/agriculture-businesses-png.webp',
    ];

    public function test_every_industry_resolves_to_its_own_existing_photo(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach ([CorporateProfile::defaultSectors(), CorporateProfile::sectors()] as $sectors) {
            $this->assertEqualsCanonicalizing(array_keys(self::PHOTOS), array_column($sectors, 'id'));

            $seen = [];
            foreach ($sectors as $sector) {
                $tile = IndustryPhoto::tile($sector);
                $header = IndustryPhoto::header($sector);

                $this->assertNotNull($tile, "{$sector['id']} has no tile photo");
                $this->assertSame(self::PHOTOS[$sector['id']], $tile['src'], "{$sector['id']} tile photo");
                $this->assertSame(self::PHOTOS[$sector['id']], $header['src'], "{$sector['id']} page photo");
                $this->assertFileExists(public_path($tile['src']));
                $this->assertNotContains($tile['src'], $seen, "{$sector['id']} shares a photo");
                $seen[] = $tile['src'];
            }
        }
    }

    public function test_every_photo_in_the_industries_folder_belongs_to_an_industry_slug(): void
    {
        $slugs = array_column(CorporateProfile::defaultSectors(), 'slug');

        foreach (glob(public_path('images/industries/*.webp')) as $file) {
            $this->assertContains(basename($file, '.webp'), $slugs, basename($file).' matches no industry slug, so it is never shown');
        }
    }

    public function test_professional_services_shows_the_consultant_photo_on_every_page(): void
    {
        $this->seed(DatabaseSeeder::class);
        $src = 'images/industries/professional-services-png.webp';
        $alt = 'alt="Consultant meeting a client in a small office"';

        foreach (['/', '/industries', '/industries/professional-services-png'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString($src, $html, $url);
            $this->assertStringContainsString($alt, $html, $url);
            $this->assertStringNotContainsString('images/sectors/professional.webp', $html, $url);
        }

        // Another industry's page lists Professional services among the others, with the same photo.
        $this->assertStringContainsString($src, $this->get('/industries/retail-trade-services-png')->getContent());
    }
}
