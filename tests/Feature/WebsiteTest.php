<?php

namespace Tests\Feature;

use App\Data\CorporateProfile;
use App\Livewire\Admin\Dashboard;
use App\Livewire\ContactForm;
use App\Mail\NewConsultationInquiry;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_seo_metadata_and_livewire_components(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<meta name="robots" content="index, follow', false)
            ->assertSee('@keydown.escape.window="if (mobileOpen) { mobileOpen = false; $refs.menuToggle.focus() }"', false)
            ->assertSee('Das Kapital Limited')
            ->assertDontSee('DAS KAPITAL LIMITED')
            ->assertSee('Smarter numbers. Stronger business. Built for Papua New Guinea.')
            ->assertSee('application/ld+json', false)
            ->assertSee('AccountingService', false)
            ->assertDontSee('FAQPage', false)
            ->assertSee('href="'.url('/book-assessment').'"', false)
            ->assertSee('href="tel:+67575388212"', false)
            ->assertSee('href="https://wa.me/67575388212"', false)
            ->assertDontSee('Get Started')
            ->assertDontSee('profile-dialog', false)
            ->assertDontSee('consultation-dialog', false);
    }

    public function test_hero_shows_the_sample_ledger_in_its_finished_state(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Kapital PNG &middot; Monthly report &middot; Sample', $html);
        $this->assertStringContainsString('report-sheet relative mr-3 mb-3 lg:-rotate-1', $html);
        $this->assertStringContainsString('absolute inset-0 translate-x-3 translate-y-3 border border-rule bg-white', $html);
        $this->assertStringContainsString('images/logo-kapital-png.png', $html);
        $this->assertStringContainsString('Supplier invoice (duplicate)', $html);
        $this->assertSame(3, substr_count($html, '>Matched</span>'));
        $this->assertMatchesRegularExpression('/text-variance">Flagged<\/span>/', $html);
        $this->assertStringContainsString('Cash is up K&nbsp;12,400 on last month. One duplicate invoice is flagged for review.', $html);
        $this->assertStringContainsString('Sample figures for illustration only.', $html);
        $this->assertStringNotContainsString('hero-dashboard', $html);

        // Motion only when allowed: the finished state is the default.
        $css = file_get_contents(base_path('resources/css/app.css'));
        $this->assertMatchesRegularExpression('/@media \(prefers-reduced-motion: no-preference\) \{\s*\.ledger-pending/', $css);
        $this->assertStringNotContainsString('infinite', $css);
    }

    public function test_tax_form_photo_and_home_photos_are_gone(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/services/cloud-bookkeeping-png')->assertOk()
            ->assertDontSee('cloud-bookkeeping.jpg', false)
            ->assertDontSee('<picture', false);
        $this->get('/')->assertOk()->assertDontSee('<picture', false);
        $this->get('/services/ai-financial-analytics')->assertOk()->assertSee('images/services/ai-analytics.webp', false);

        $this->assertFileDoesNotExist(public_path('images/services/cloud-bookkeeping.jpg'));
    }

    public function test_kapital_png_is_the_only_visible_brand(): void
    {
        $this->seed(DatabaseSeeder::class);

        $home = $this->get('/')->assertOk();
        $home->assertSee('<meta property="og:site_name" content="Kapital PNG">', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/logo-kapital-png.png').'">', false)
            ->assertSee('"name": "Kapital PNG"', false)
            ->assertSee('"legalName": "Das Kapital Limited"', false)
            ->assertSee('"logo": "'.asset('images/logo-kapital-png.png').'"', false)
            ->assertSee('href="'.asset('favicon.ico').'"', false)
            ->assertSee('href="'.asset('apple-touch-icon.png').'"', false)
            ->assertDontSee('logo-das-kapital', false)
            ->assertDontSee('A service of Das Kapital Limited', false);

        $this->get('/about')->assertOk()->assertSee('<title>About Kapital PNG</title>', false);

        // The legal entity is visible in exactly two places: the footer copyright and the privacy policy "Who we are" line.
        $copyright = '&copy; '.date('Y').' Kapital PNG, a trading name of Das Kapital Limited';

        foreach (['/', '/services', '/services/advisory-outsourced-support', '/industries', '/industries/agriculture-businesses-png', '/how-we-work', '/about', '/insights', '/insights/xero-cloud-bookkeeping-png-gst-compliance', '/insights/ai-aided-financial-analytics-for-png-business-owners', '/contact', '/book-assessment', '/privacy-policy'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsStringIgnoringCase('das kapital', $this->visibleText($html), $url);
            $this->assertStringContainsString($copyright, $html, $url);

            if ($url !== '/about') {
                $this->assertMatchesRegularExpression('/<title>[^<]+\\| Kapital PNG<\\/title>/', $html, "{$url} title");
            }
        }

        $this->get('/privacy-policy')->assertSee('This website is run by Das Kapital Limited', false);
    }

    /**
     * Page text a visitor can see or a crawler shows, with the footer copyright,
     * the privacy "Who we are" line and JSON-LD removed.
     */
    private function visibleText(string $html): string
    {
        $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html);
        $html = str_replace(' a trading name of Das Kapital Limited', '', $html);
        $html = str_replace('This website is run by Das Kapital Limited', '', $html);

        return $html;
    }

    public function test_public_pages_are_light_only_with_rules_instead_of_shadows(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['/', '/services', '/services/cloud-bookkeeping-png', '/industries', '/industries/ngos-not-for-profit-png', '/how-we-work', '/about', '/insights', '/contact', '/book-assessment'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertDoesNotMatchRegularExpression('/[\s"\']dark:/', $html, "{$url} has a dark: class");
            $this->assertDoesNotMatchRegularExpression('/\bshadow-(sm|md|lg|xl|2xl)\b/', $html, "{$url} has a soft shadow");
            $this->assertDoesNotMatchRegularExpression('/class="[^"]*\buppercase\b/', $html, "{$url} has an all-caps label");
            $this->assertStringContainsString('<meta name="color-scheme" content="light">', $html);
        }
    }

    public function test_all_public_seo_pages_insights_and_sitemap_return_ok(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/about')->assertOk()->assertSee('Our mission');
        $this->get('/services')->assertOk()->assertSee('Our services');
        $this->get('/industries')->assertOk()->assertSee('Import and export')
            ->assertSee('>Industries</a>', false)
            ->assertDontSee('>Sectors</a>', false);
        $this->get('/how-we-work')->assertOk()->assertSee('What we need from you');
        $this->get('/insights')->assertOk()->assertSee('Practical articles on Xero, GST, payroll and cash flow');
        $this->get('/contact')->assertOk()->assertSeeLivewire(ContactForm::class);

        foreach (CorporateProfile::services() as $service) {
            $this->get('/services/'.$service['slug'])
                ->assertOk()
                ->assertSee($service['title']);
        }

        foreach (CorporateProfile::sectors() as $sector) {
            $this->get('/industries/'.$sector['slug'])
                ->assertOk()
                ->assertSee($sector['name']);
        }

        foreach (Post::published()->get() as $post) {
            $this->get('/insights/'.$post->slug)
                ->assertOk()
                ->assertSee($post->title);
        }

        $this->get('/services/non-existent-service')->assertNotFound();
        $this->get('/industries/non-existent-sector')->assertNotFound();
        $this->get('/insights/non-existent-post')->assertNotFound();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertDontSee('/ai-studio', false)
            ->assertSee('/how-we-work', false)
            ->assertSee('/services/cloud-bookkeeping-png', false)
            ->assertSee('/industries/ngos-not-for-profit-png', false)
            ->assertSee('/insights/xero-cloud-bookkeeping-png-gst-compliance', false);
    }

    public function test_copy_v1_wording_and_to_confirm_highlights(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Cloud bookkeeping and Xero services in PNG | Kapital PNG</title>', false)
            ->assertSee('Does this sound like your business?')
            ->assertSee('Reports in plain language')
            ->assertSee('Latest insights')
            ->assertSee('<mark class="to-confirm">[To confirm: Xero partner badge, if Kapital PNG is a Xero partner]</mark>', false)
            ->assertSee('<mark class="to-confirm">[To confirm: business email on daskapitalpng.com]</mark>', false)
            ->assertSee('href="mailto:daskapitalltd@gmail.com"', false)
            ->assertSee('&copy; '.date('Y').' Kapital PNG, a trading name of Das Kapital Limited', false);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('<mark class="to-confirm">[To confirm: reply time]</mark>', false)
            ->assertSee('<mark class="to-confirm">[To confirm: street address and opening hours]</mark>', false);

        $this->get('/about')->assertOk()
            ->assertSee('<mark class="to-confirm">[To confirm: team names, roles, qualifications and photos]</mark>', false);

        $this->get('/industries/ngos-not-for-profit-png')->assertOk()
            ->assertSee('Bookkeeping for NGOs and not-for-profits')
            ->assertSee('Common problems we fix')
            ->assertSee('How we help');
    }

    public function test_service_faq_schema_leaves_out_placeholders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/services/ai-financial-analytics')->assertOk()
            ->assertSee('"@type": "FAQPage"', false)
            ->assertSee('<mark class="to-confirm">[To confirm: which AI tools are used and how client data is handled]</mark>', false);

        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $blocks);
        $faq = collect($blocks[1])->map(fn ($json) => json_decode($json, true))->firstWhere('@type', 'FAQPage');

        $this->assertNotNull($faq);
        $this->assertStringNotContainsString('To confirm', json_encode($faq));
        $this->assertNotContains('Is my data shared with AI companies?', array_column($faq['mainEntity'], 'name'));
        $this->assertCount(3, $faq['mainEntity']);

        $this->get('/services/cloud-bookkeeping-png')->assertOk()
            ->assertSee('What you get')
            ->assertSee('Related:');
    }

    public function test_ai_studio_redirects_permanently_to_the_analytics_service(): void
    {
        $this->get('/ai-studio')
            ->assertStatus(301)
            ->assertRedirect('/services/ai-financial-analytics');

        $this->get('/')->assertDontSee('AI Studio');
    }

    public function test_contact_form_stores_inquiry_and_queues_mail(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('fullName', 'Kila Vagi')
            ->set('businessName', 'Waigani Trading Ltd')
            ->set('email', 'kila@waiganitrading.com.pg')
            ->set('phone', '+675 7000 1234')
            ->set('message', 'Looking to move from Excel to Xero.')
            ->call('submit')
            ->assertRedirect(route('thank-you'));

        $this->assertDatabaseHas('inquiries', [
            'full_name' => 'Kila Vagi',
            'business_name' => 'Waigani Trading Ltd',
            'email' => 'kila@waiganitrading.com.pg',
            'source_page' => 'contact-page',
        ]);

        Mail::assertQueued(NewConsultationInquiry::class);
    }

    public function test_contact_form_validates_required_fields_and_blocks_honeypot(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors(['fullName', 'businessName', 'email', 'message']);

        Livewire::test(ContactForm::class)
            ->set('websiteUrl', 'https://spam.example.com')
            ->set('fullName', 'Spam Bot')
            ->set('businessName', 'Spam Co')
            ->set('email', 'bot@example.com')
            ->call('submit')
            ->assertRedirect(route('thank-you'));

        $this->assertSame(0, Inquiry::count());
        Mail::assertNothingSent();
    }

    public function test_admin_panel_requires_authentication_and_allows_backend_management(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Admin Sign In')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSeeLivewire(Dashboard::class);

        $inquiry = Inquiry::create([
            'service_topic' => 'Xero Migration',
            'full_name' => 'Maria Gere',
            'business_name' => 'NCD Logistics',
            'email' => 'maria@ncdlogistics.com.pg',
            'sector' => 'Import & Export Businesses',
            'status' => 'new',
        ]);

        Livewire::actingAs($admin)
            ->test(Dashboard::class)
            ->call('selectInquiry', $inquiry->id)
            ->set('selectedInquiryStatus', 'qualified')
            ->set('selectedInquiryNotes', 'Scheduled discovery call.')
            ->call('saveInquiryUpdate')
            ->call('setTab', 'posts')
            ->call('newPost')
            ->set('postTitle', 'PNG Payroll & Superannuation in Xero')
            ->set('postExcerpt', 'A practical guide for PNG employers.')
            ->set('postBody', 'Detailed guide content for PNG SMEs.')
            ->call('savePost');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'qualified',
            'admin_notes' => 'Scheduled discovery call.',
        ]);

        $this->assertDatabaseHas('posts', [
            'slug' => 'png-payroll-superannuation-in-xero',
            'is_published' => true,
        ]);
    }
}
