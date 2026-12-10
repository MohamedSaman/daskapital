<?php

namespace Tests\Feature;

use App\Data\CorporateProfile;
use App\Models\Sector;
use App\Support\IndustryPhoto;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Batch 14: the eight industries from INDUSTRIES.md (client document, 10 December 2026). */
class IndustriesContentTest extends TestCase
{
    use RefreshDatabase;

    private const ORDER = [
        'retail' => ['retail-trade-services-png', 'Retail, trade and services'],
        'import-export' => ['import-export-businesses-png', 'Import and export'],
        'construction' => ['construction-contracting-png', 'Construction and contracting'],
        'mining' => ['mining-resource-suppliers-png', 'Mining and resource-sector suppliers'],
        'professional' => ['professional-practices-consultancies-png', 'Professional practices'],
        'hospitality' => ['hospitality-tourism-operators-png', 'Hospitality and tourism'],
        'ngos' => ['ngos-not-for-profit-png', 'NGOs and not-for-profits'],
        'agriculture' => ['agriculture-businesses-png', 'Agriculture'],
    ];

    public function test_migration_moves_the_old_seven_industries_to_the_new_eight(): void
    {
        $migration = require database_path('migrations/2026_12_10_000001_apply_industries_content.php');
        $migration->down();

        // The seven industries as they were before the migration, Start-ups included.
        DB::table('sectors')->delete();
        $old = [
            ['retail', 'retail-trade-services-png', 'Retail, trade and services'],
            ['import-export', 'import-export-businesses-png', 'Import and export'],
            ['professional', 'professional-practices-consultancies-png', 'Professional practices and consultancies'],
            ['hospitality', 'hospitality-tourism-operators-png', 'Hospitality and tourism'],
            ['ngos', 'ngos-not-for-profit-png', 'NGOs and not-for-profits'],
            ['agriculture', 'agriculture-businesses-png', 'Agriculture'],
            ['startups', 'startups-moving-off-manual-books-png', 'Start-ups and growing businesses'],
        ];
        foreach ($old as $index => [$key, $slug, $name]) {
            DB::table('sectors')->insert([
                'key' => $key, 'slug' => $slug, 'name' => $name, 'short_name' => $name,
                'description' => 'Old focus line', 'icon' => 'store', 'kpi_focus' => '',
                'image' => '/images/sectors/x.webp', 'fallback_image' => '/images/sectors/x.jpg',
                'seo_title' => 'Old', 'seo_description' => 'Old', 'pain_points' => json_encode(['Old problem']),
                'service_keys' => json_encode(['cloud-bookkeeping']), 'sort_order' => $index + 1, 'is_active' => true,
            ]);
        }

        $migration->up();

        $this->assertFalse(Schema::hasColumn('sectors', 'pain_points'));
        $this->assertFalse(Schema::hasColumn('sectors', 'service_keys'));

        $rows = DB::table('sectors')->orderBy('sort_order')->get();
        $this->assertSame(array_keys(self::ORDER), $rows->pluck('key')->all());
        $this->assertSame(range(1, 8), $rows->pluck('sort_order')->map(fn ($v) => (int) $v)->all());
        $this->assertSame(0, DB::table('sectors')->where('key', 'startups')->count());

        $defaults = array_column(CorporateProfile::defaultSectors(), null, 'id');
        foreach ($rows as $row) {
            [$slug, $name] = self::ORDER[$row->key];
            $this->assertSame($slug, $row->slug);
            $this->assertSame($name, $row->name);
            $this->assertSame($defaults[$row->key]['focusLine'], $row->focus_line);
            $this->assertSame($defaults[$row->key]['description'], $row->description);
            $this->assertSame($defaults[$row->key]['howWeHelp'], json_decode($row->how_we_help, true));
            $this->assertSame($defaults[$row->key]['outcome'], $row->outcome);
            $this->assertTrue((bool) $row->is_active);
        }
    }

    public function test_seeder_stores_the_eight_industries_worded_as_in_industries_md(): void
    {
        // A leftover Start-ups row from an older seed is removed.
        $this->seed(DatabaseSeeder::class);
        Sector::create(['key' => 'startups', 'slug' => 'startups-moving-off-manual-books-png', 'name' => 'Start-ups', 'description' => 'x', 'icon' => 'store', 'kpi_focus' => '', 'image' => 'x', 'fallback_image' => 'x', 'seo_title' => 'x', 'seo_description' => 'x', 'sort_order' => 9]);
        $this->seed(DatabaseSeeder::class);
        Cache::flush();

        $sectors = CorporateProfile::sectors();
        $this->assertSame(array_keys(self::ORDER), array_column($sectors, 'id'));

        $construction = $sectors[2];
        $this->assertSame('Job costing, progress claims, retentions and subcontractor payments', $construction['focusLine']);
        $this->assertSame('Contractors carry large costs before they are paid. Late progress claims, untracked variations and mixed-up job costs can quietly drain cash.', $construction['description']);
        $this->assertSame([
            'Job-by-job costing and profitability reports',
            'Progress claim and retention tracking',
            'Subcontractor and supplier payment records',
            'Payroll for site and office staff',
            'Cash-flow forecasts for upcoming projects',
        ], $construction['howWeHelp']);
        $this->assertSame('Know which jobs make money before the next tender.', $construction['outcome']);

        $mining = $sectors[3];
        $this->assertSame('Invoicing large clients, contract compliance and multi-currency records', $mining['focusLine']);
        $this->assertSame("Be ready when your client's auditors, or your bank, ask for your records.", $mining['outcome']);
        $this->assertCount(5, $mining['howWeHelp']);

        $this->assertSame('Professional practices', $sectors[4]['name']);
        $this->assertSame('Turn your hours into invoices, and your invoices into cash.', $sectors[4]['outcome']);

        // Every list has four or five items and every text is filled.
        foreach ($sectors as $sector) {
            $this->assertNotEmpty($sector['focusLine']);
            $this->assertNotEmpty($sector['description']);
            $this->assertNotEmpty($sector['outcome']);
            $this->assertContains(count($sector['howWeHelp']), [4, 5], $sector['id']);
            $this->assertLessThanOrEqual(60, strlen($sector['seoTitle']), $sector['id']);
        }
    }

    public function test_start_ups_page_redirects_to_industries_and_left_the_sitemap(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/industries/startups-moving-off-manual-books-png')->assertStatus(301)->assertRedirect('/industries');

        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringNotContainsString('startups', $sitemap);
        $this->assertStringContainsString(route('sectors.show', 'construction-contracting-png'), $sitemap);
        $this->assertStringContainsString(route('sectors.show', 'mining-resource-suppliers-png'), $sitemap);

        // The Xero setup service's related link now points to the industries page.
        $xero = $this->get('/services/xero-setup-migration')->assertOk()->getContent();
        $this->assertStringNotContainsString('startups-moving-off-manual-books-png', $xero);
        $this->assertMatchesRegularExpression('/<a href="'.preg_quote(url('/industries'), '/').'" class="group flex[^"]*">.*?Industries we work with/s', $xero);

        foreach (['/', '/industries', '/industries/agriculture-businesses-png'] as $url) {
            $this->assertStringNotContainsString('startups-moving-off-manual-books-png', $this->get($url)->getContent(), $url);
        }
    }

    public function test_construction_and_mining_photos_are_1200px_webp_with_their_alt_text(): void
    {
        foreach (['construction-contracting-png' => 'Site manager reviewing plans on a tablet at a construction site', 'mining-resource-suppliers-png' => 'Supply manager with a tablet beside equipment at a mine site'] as $slug => $alt) {
            $file = public_path("images/industries/{$slug}.webp");
            $this->assertFileExists($file);
            [$width, , $type] = getimagesize($file);
            $this->assertSame(1200, $width, $slug);
            $this->assertSame(IMAGETYPE_WEBP, $type, $slug);

            $sector = collect(CorporateProfile::defaultSectors())->firstWhere('slug', $slug);
            $tile = IndustryPhoto::tile($sector);
            $this->assertSame("images/industries/{$slug}.webp", $tile['src']);
            $this->assertSame($alt, $tile['alt']);
            $this->assertFileExists(public_path(ltrim($sector['fallbackImage'], '/')), "{$slug} og:image");
        }

        foreach (['industries/construction.png', 'industries/mining.png', 'industries/construction.webp', 'industries/mining.webp', 'industries/startups-moving-off-manual-books-png.webp', 'sectors/startups.webp', 'sectors/startups.jpg'] as $gone) {
            $this->assertFileDoesNotExist(public_path('images/'.$gone));
        }
    }
}
