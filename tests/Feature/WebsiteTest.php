<?php

namespace Tests\Feature;

use App\Data\CorporateProfile;
use App\Livewire\Admin\Dashboard;
use App\Livewire\ConsultationModal;
use App\Livewire\ContactForm;
use App\Livewire\SolutionBuilder;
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
            ->assertSee('DAS KAPITAL LIMITED')
            ->assertSee('Smarter Numbers. Stronger Business.')
            ->assertSee('application/ld+json', false)
            ->assertSee('AccountingService', false)
            ->assertSee('FAQPage', false)
            ->assertSeeLivewire(SolutionBuilder::class)
            ->assertSeeLivewire(ConsultationModal::class);
    }

    public function test_all_public_seo_pages_insights_and_sitemap_return_ok(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/about')->assertOk()->assertSee('Our Mission');
        $this->get('/services')->assertOk()->assertSee('Cloud Bookkeeping Services');
        $this->get('/ai-studio')->assertOk()->assertSee('Kapital PNG AI Analytics')->assertSeeLivewire(SolutionBuilder::class);
        $this->get('/industries')->assertOk()->assertSee('Import &amp; Export Businesses', false)
            ->assertSee('>Industries</a>', false)
            ->assertDontSee('>Sectors</a>', false);
        $this->get('/how-we-work')->assertOk()->assertSee('Five Structured Steps to Real-Time Financial Clarity');
        $this->get('/insights')->assertOk()->assertSee('PNG Cloud Bookkeeping');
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
            ->assertSee('/ai-studio', false)
            ->assertSee('/how-we-work', false)
            ->assertSee('/services/cloud-bookkeeping-png', false)
            ->assertSee('/industries/ngos-not-for-profit-png', false)
            ->assertSee('/insights/xero-cloud-bookkeeping-png-gst-compliance', false);
    }

    public function test_solution_builder_computes_tiers_and_dispatches_consultation_event(): void
    {
        Livewire::test(SolutionBuilder::class)
            ->assertSee('Growth Enterprise Tier')
            ->set('monthlyTxVolume', 200)
            ->assertSee('Emerging SME Tier')
            ->set('monthlyTxVolume', 1200)
            ->assertSee('Multi-Unit Commercial Tier')
            ->call('setCadence', 'daily')
            ->assertSee('Daily Live Treasury &amp; Books', false)
            ->call('setAiLevel', 'cfo')
            ->assertSee('Outsourced Finance + Full AI Advisory')
            ->call('requestProposal')
            ->assertDispatched('open-consultation');
    }

    public function test_consultation_modal_validates_stores_inquiry_and_sends_mail(): void
    {
        Mail::fake();

        Livewire::test(ConsultationModal::class)
            ->call('prepareModal', 'Cloud Bookkeeping Services', [
                'tierLabel' => 'Growth Enterprise Tier',
                'cadenceLabel' => 'Weekly Cloud Pulse',
                'aiName' => 'Executive AI Analytics Suite',
                'monthlyTxVolume' => 350,
                'needsXeroMigration' => true,
            ])
            ->set('fullName', 'Kila Vagi')
            ->set('businessName', 'Waigani Trading Ltd')
            ->set('email', 'kila@waiganitrading.com.pg')
            ->set('phone', '+675 7000 1234')
            ->set('sector', 'Retail, Trade & Services')
            ->set('message', 'Looking to move from Excel to Xero.')
            ->call('submit')
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('inquiries', [
            'full_name' => 'Kila Vagi',
            'business_name' => 'Waigani Trading Ltd',
            'email' => 'kila@waiganitrading.com.pg',
            'source_page' => 'consultation-modal',
        ]);

        Mail::assertQueued(NewConsultationInquiry::class);
    }

    public function test_contact_form_validates_required_fields_and_blocks_honeypot(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors(['fullName', 'businessName', 'email']);

        Livewire::test(ContactForm::class)
            ->set('websiteUrl', 'https://spam.example.com')
            ->set('fullName', 'Spam Bot')
            ->set('businessName', 'Spam Co')
            ->set('email', 'bot@example.com')
            ->call('submit')
            ->assertSet('submitted', true);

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
