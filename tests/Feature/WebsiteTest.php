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

        $this->assertStringContainsString('Das Kapital</span> &middot; Monthly report &middot; Sample', $html);
        // One upright card: no tilt, no second sheet behind it.
        $this->assertSame(1, substr_count($html, 'class="report-card '));
        $this->assertStringNotContainsString('report-sheet', $html);
        $this->assertStringNotContainsString('translate-x-3 translate-y-3', $html);
        $this->assertDoesNotMatchRegularExpression('/\brotate-/', $html);
        $this->assertStringNotContainsString('logo-kapital-png', $html);
        $this->assertStringContainsString('Supplier invoice (duplicate)', $html);
        $this->assertSame(2, substr_count($html, '>Matched</span>'));
        $this->assertStringNotContainsString('Fuel and transport', $html);
        $this->assertMatchesRegularExpression('/status-pill [^"]*bg-flag-bg text-flag">Flagged<\/span>/', $html);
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

    public function test_das_kapital_limited_is_the_only_brand(): void
    {
        $this->seed(DatabaseSeeder::class);

        $home = $this->get('/')->assertOk();
        $home->assertSee('<meta property="og:site_name" content="Das Kapital Limited">', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/og-das-kapital.png').'">', false)
            ->assertSee('"name": "Das Kapital Limited"', false)
            ->assertSee('"legalName": "Das Kapital Limited"', false)
            ->assertSee('"logo": "'.asset('images/logo-mark-das-kapital.png').'"', false)
            ->assertSee('href="'.asset('favicon.ico').'"', false)
            ->assertSee('href="'.asset('apple-touch-icon.png').'"', false)
            ->assertDontSee('trading name', false);

        $this->assertStringNotContainsString('"name": "Kapital PNG"', $this->get('/insights/xero-cloud-bookkeeping-png-gst-compliance')->getContent());
        $this->get('/about')->assertOk()->assertSee('<title>About Das Kapital Limited</title>', false);
        $this->assertFileDoesNotExist(public_path('images/logo-kapital-png.png'));
        $this->assertFileExists(public_path('images/og-das-kapital.png'));
        $this->assertFileExists(public_path('images/logo-mark-das-kapital.png'));
        $this->assertStringContainsString('aria-label="Das Kapital Limited"', $home->getContent());

        $copyright = '&copy; '.date('Y').' Das Kapital Limited</p>';

        foreach (['/', '/services', '/services/advisory-outsourced-support', '/industries', '/industries/agriculture-businesses-png', '/how-we-work', '/about', '/insights', '/insights/xero-cloud-bookkeeping-png-gst-compliance', '/insights/ai-aided-financial-analytics-for-png-business-owners', '/contact', '/book-assessment', '/privacy-policy'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsStringIgnoringCase('kapital png', $html, $url);
            $this->assertStringNotContainsString('logo-kapital-png', $html, $url);
            $this->assertStringContainsString($copyright, $html, $url);

            if ($url !== '/about') {
                $this->assertMatchesRegularExpression('/<title>[^<]+\\| Das Kapital<\\/title>/', $html, "{$url} title");
            }
        }

        $this->get('/privacy-policy')->assertSee('This website is run by Das Kapital Limited', false)->assertDontSee('trading as', false);
    }

    public function test_public_pages_are_light_only_with_rules_and_one_shadow(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['/', '/services', '/services/cloud-bookkeeping-png', '/industries', '/industries/ngos-not-for-profit-png', '/how-we-work', '/about', '/insights', '/contact', '/book-assessment'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertDoesNotMatchRegularExpression('/[\s"\']dark:/', $html, "{$url} has a dark: class");
            // The hero report card is the only shadow on the site.
            $this->assertDoesNotMatchRegularExpression('/\bshadow-(?!card\b)[a-z0-9\[]/', $html, "{$url} has a shadow other than the hero card");
            $this->assertSame($url === '/' ? 1 : 0, preg_match_all('/\bshadow-card\b/', $html), "{$url} shadow-card count");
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

    public function test_copy_v1_wording_with_unconfirmed_facts_left_out(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Cloud bookkeeping and Xero services in PNG | Das Kapital</title>', false)
            ->assertSee('Does this sound like your business?')
            ->assertSee('Reports in plain language')
            ->assertSee('Latest insights')
            ->assertSee('href="mailto:daskapitalltd@gmail.com"', false)
            ->assertSee('&copy; '.date('Y').' Das Kapital Limited</p>', false);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('use the form and we&#039;ll get back to you as soon as possible.', false)
            ->assertSee('href="mailto:daskapitalltd@gmail.com"', false)
            ->assertDontSee('>Office</dt>', false);

        $this->get('/about')->assertOk()
            ->assertDontSee('Our team');

        $this->get('/industries/ngos-not-for-profit-png')->assertOk()
            ->assertSee('Bookkeeping for NGOs and not-for-profits')
            ->assertDontSee('Common problems we fix')
            ->assertSee('How we help');
    }

    public function test_faq_items_without_a_confirmed_answer_are_hidden(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/services/ai-financial-analytics')->assertOk()
            ->assertSee('"@type": "FAQPage"', false)
            ->assertDontSee('Is my data shared with AI companies?')
            ->assertSee('A monthly report with your key figures and a one-page summary in plain English.');

        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $blocks);
        $faq = collect($blocks[1])->map(fn ($json) => json_decode($json, true))->firstWhere('@type', 'FAQPage');

        $this->assertNotNull($faq);
        $this->assertStringNotContainsString('To confirm', json_encode($faq));
        $this->assertNotContains('Is my data shared with AI companies?', array_column($faq['mainEntity'], 'name'));
        $this->assertCount(3, $faq['mainEntity']);

        $this->get('/services/cloud-bookkeeping-png')->assertOk()
            ->assertSee('What you get')
            ->assertSee('>Related</h2>', false);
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

    public function test_logo_favicon_and_social_images_are_generated_at_the_right_sizes(): void
    {
        // Two SVG logos with fixed fills: outlined paths, no font dependency, viewBox with no margin.
        // Sky: frame, box and KAPITAL accent, DAS letters white. Footer: all white, DAS letters footer blue.
        // The DAS letters are their own path drawn over a solid box, not holes.
        foreach (['logo-das-kapital.svg' => ['#0284C7', '#FFFFFF'], 'logo-das-kapital-footer.svg' => ['#FFFFFF', '#075985']] as $file => [$ink, $letters]) {
            $svg = file_get_contents(public_path('images/'.$file));
            $this->assertStringStartsWith('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 341.91 94.32">', $svg, $file);
            // Batch 15: the frame is exactly 29:8 (145 x 40 and 116 x 32 px, every edge on a whole pixel)
            // and its ring is 2.04 thick on all four sides.
            $this->assertEqualsWithDelta(29 / 8, 341.91 / 94.32, 1e-9);
            $this->assertStringContainsString('d="M0 0 341.91 0 341.91 94.32 0 94.32ZM2.04 2.04 339.87 2.04 339.87 92.28 2.04 92.28Z', $svg, $file);
            $this->assertSame(2, substr_count($svg, '<path fill="'.$ink.'"'), $file);
            $this->assertSame(1, substr_count($svg, '<path fill="'.$letters.'" d='), $file);
            $this->assertMatchesRegularExpression('/<path fill="'.$letters.'" d="[^"]+"\/><\/svg>
$/', $svg, $file);
            $this->assertStringContainsString('fill-rule="evenodd"', $svg);
            $this->assertStringNotContainsString('currentColor', $svg);
            $this->assertStringNotContainsString('<text', $svg);
            $this->assertStringNotContainsString('font-family', $svg);
        }

        // The batch 11 PNG logos are gone; the PNG source stays as the reference.
        $this->assertFileDoesNotExist(public_path('images/logo-das-kapital.png'));
        $this->assertFileDoesNotExist(public_path('images/logo-das-kapital-light.png'));
        $this->assertFileExists(public_path('images/logo-das-kapital-source.png'));

        $this->assertSame([32, 32], array_slice(getimagesize(public_path('favicon-32.png')), 0, 2));
        $this->assertSame([180, 180], array_slice(getimagesize(public_path('apple-touch-icon.png')), 0, 2));
        $this->assertSame([512, 512], array_slice(getimagesize(public_path('images/logo-mark-das-kapital.png')), 0, 2));
        $this->assertSame([1200, 630], array_slice(getimagesize(public_path('images/og-das-kapital.png')), 0, 2));

        // favicon.ico holds 16, 32 and 48px images.
        $ico = file_get_contents(public_path('favicon.ico'));
        $header = unpack('vreserved/vtype/vcount', $ico);
        $this->assertSame(1, $header['type']);
        $sizes = [];
        for ($i = 0; $i < $header['count']; $i++) {
            $sizes[] = ord($ico[6 + 16 * $i]) ?: 256;
        }
        sort($sizes);
        $this->assertSame([16, 32, 48], $sizes);

        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('<link rel="icon" type="image/png" sizes="32x32" href="'.asset('favicon-32.png').'">', $html);
    }
}
