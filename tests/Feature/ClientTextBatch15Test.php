<?php

namespace Tests\Feature;

use App\Livewire\BookAssessment;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Client text changes of 14 December 2026 (batch 15).
 */
class ClientTextBatch15Test extends TestCase
{
    use RefreshDatabase;

    private const OLD_PROFESSIONAL = [
        'slug' => 'professional-practices-consultancies-png',
        'name' => 'Professional practices',
        'short_name' => 'Professional practices',
        'description' => 'Consultancies, law and accounting firms, clinics and agencies sell time and expertise. Revenue is lost when time is not billed or invoices are not chased.',
        'seo_title' => 'Bookkeeping for professional firms in PNG | Das Kapital',
        'seo_description' => 'Bookkeeping for professional practices in Papua New Guinea: billable time, unpaid invoices and cash flow.',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Cache::flush();
    }

    public function test_home_names_cloud_accounting_platforms_not_xero_in_hero_and_what_we_do(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('We keep your books up to date on cloud accounting platforms and explain your numbers in plain language', $html);
        $this->assertMatchesRegularExpression('/<li class="trust-item[^"]*">.*?Cloud accounting platforms\s*<\/li>/s', $html);
        $this->assertStringContainsString('Four services, built around cloud accounting platforms. Use one, or combine them.', $html);
        $this->assertStringContainsString('Your cash position in the cloud, any time.', $html);
        $this->assertStringContainsString('<meta name="description" content="Books kept up to date on cloud accounting platforms, with reports in plain language', $html);
        $this->assertStringContainsString('We work with Xero, MYOB, QuickBooks, Zoho and other cloud platforms.', $html);
        $this->assertStringContainsString('We set up or clean up your cloud accounting file, bank feeds and chart of accounts.', $html);
    }

    public function test_about_adds_accounting_and_names_the_platforms(): void
    {
        $html = $this->get('/about')->assertOk()->getContent();

        // Intro, meta description and the og/twitter copies of it.
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'providing cloud bookkeeping, accounting and analytics'));
        $this->assertStringNotContainsString('providing cloud bookkeeping and analytics', $html);
        $this->assertStringContainsString('run on cloud platforms like Xero, MYOB, QuickBooks, Zoho and others, but few local providers', $html);
    }

    public function test_services_contact_and_book_assessment_wording(): void
    {
        $this->get('/services')->assertOk()->assertSee('Four services, built around cloud accounting platforms.');
        $this->get('/contact')->assertOk()->assertSee('about bookkeeping, cloud accounting and financial reporting.', false);

        $this->get('/services/cloud-bookkeeping-png')->assertOk()
            ->assertSee('kept directly in your cloud accounting platform, so you always know')
            ->assertSee('Daily, weekly or monthly bookkeeping on Xero, MYOB, QuickBooks, Zoho and other cloud platforms')
            ->assertSee('Books kept current in your cloud accounting platform on a daily, weekly or monthly cycle', false);

        $this->get('/services/ai-financial-analytics')->assertOk()
            ->assertSee('built on your cloud accounting data', false)
            ->assertSee('It works with Xero, MYOB, QuickBooks, Zoho and other cloud accounting platforms.');

        $this->assertContains('Xero, MYOB, QuickBooks or Zoho', BookAssessment::BOOKS_METHODS);
        $this->assertNotContains('Xero', BookAssessment::BOOKS_METHODS);
        $this->assertLessThanOrEqual(60, max(array_map('strlen', BookAssessment::BOOKS_METHODS)));
    }

    public function test_professional_services_page_tiles_and_old_url_redirect(): void
    {
        $html = $this->get('/industries/professional-services-png')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<h1[^>]*>\s*Bookkeeping for professional services\s*<\/h1>/', $html);
        $this->assertStringContainsString('<title>Bookkeeping for professional services in PNG | Das Kapital</title>', $html);
        $this->assertStringContainsString('content="Bookkeeping for professional services in Papua New Guinea: billable time, unpaid invoices and cash flow."', $html);
        $this->assertStringContainsString('Consultancies, law firms, medical clinics and practices, architecture and engineering firms, and agencies sell time and expertise.', $html);

        $this->get('/industries/professional-practices-consultancies-png')
            ->assertStatus(301)->assertRedirect('/industries/professional-services-png');

        foreach (['/', '/industries'] as $path) {
            $page = $this->get($path)->assertOk()->getContent();
            $this->assertStringContainsString('Professional services', $page);
            $this->assertStringNotContainsString('Professional practices', $page);
            $this->assertStringNotContainsString('professional-practices-consultancies-png', $page);
        }
    }

    public function test_industry_migration_updates_live_defaults_keeps_admin_edits_and_rolls_back(): void
    {
        $migration = require database_path('migrations/2026_12_14_000001_rename_professional_practices_to_professional_services.php');

        // Live data: the old defaults, except a description edited in the admin.
        DB::table('sectors')->where('key', 'professional')->update(['description' => 'Edited in the admin.'] + self::OLD_PROFESSIONAL);

        $migration->up();
        $row = DB::table('sectors')->where('key', 'professional')->first();
        $this->assertSame('professional-services-png', $row->slug);
        $this->assertSame('Professional services', $row->name);
        $this->assertSame('Professional services', $row->short_name);
        $this->assertSame('Bookkeeping for professional services in PNG | Das Kapital', $row->seo_title);
        $this->assertSame('Bookkeeping for professional services in Papua New Guinea: billable time, unpaid invoices and cash flow.', $row->seo_description);
        $this->assertSame('Edited in the admin.', $row->description);

        // Running it again changes nothing.
        $migration->up();
        $this->assertSame('professional-services-png', DB::table('sectors')->where('key', 'professional')->value('slug'));

        $migration->down();
        $row = DB::table('sectors')->where('key', 'professional')->first();
        $this->assertSame(self::OLD_PROFESSIONAL['slug'], $row->slug);
        $this->assertSame(self::OLD_PROFESSIONAL['name'], $row->name);
        $this->assertSame('Edited in the admin.', $row->description);
    }

    public function test_service_migration_replaces_only_the_old_default_text(): void
    {
        $migration = require database_path('migrations/2026_12_14_000002_name_cloud_platforms_in_service_copy.php');

        $oldDeliverable = 'Daily, weekly or monthly bookkeeping in Xero and other cloud platforms';
        $oldAnswer = 'It works with Xero and other cloud accounting platforms. If your books are not in the cloud yet, we start with setup and migration.';

        // Live data: old defaults, an admin-added FAQ, and a summary edited in the admin.
        DB::table('services')->where('key', 'cloud-bookkeeping')->update([
            'summary' => 'Edited summary in Xero.',
            'seo_description' => 'Books kept current in Xero on a daily, weekly or monthly cycle, with payroll, GST and reconciliations handled.',
            'deliverables' => json_encode([$oldDeliverable, 'Bank feed setup and reconciliations']),
        ]);
        DB::table('services')->where('key', 'ai-analytics')->update([
            'faqs' => json_encode([['q' => 'Do I need to change my accounting software?', 'a' => $oldAnswer], ['q' => 'Added in the admin?', 'a' => 'Yes.']]),
        ]);

        $migration->up();

        $bookkeeping = DB::table('services')->where('key', 'cloud-bookkeeping')->first();
        $this->assertSame('Edited summary in Xero.', $bookkeeping->summary);
        $this->assertStringStartsWith('Books kept current in your cloud accounting platform', $bookkeeping->seo_description);
        $this->assertSame(
            ['Daily, weekly or monthly bookkeeping on Xero, MYOB, QuickBooks, Zoho and other cloud platforms', 'Bank feed setup and reconciliations'],
            json_decode($bookkeeping->deliverables, true)
        );

        $faqs = json_decode(DB::table('services')->where('key', 'ai-analytics')->value('faqs'), true);
        $this->assertCount(2, $faqs);
        $this->assertStringStartsWith('It works with Xero, MYOB, QuickBooks, Zoho', $faqs[0]['a']);
        $this->assertSame(['q' => 'Added in the admin?', 'a' => 'Yes.'], $faqs[1]);

        $migration->down();
        $this->assertSame($oldDeliverable, json_decode(DB::table('services')->where('key', 'cloud-bookkeeping')->value('deliverables'), true)[0]);
        $this->assertSame($oldAnswer, json_decode(DB::table('services')->where('key', 'ai-analytics')->value('faqs'), true)[0]['a']);
    }
}
