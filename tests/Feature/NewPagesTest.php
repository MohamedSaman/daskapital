<?php

namespace Tests\Feature;

use App\Livewire\BookAssessment;
use App\Mail\NewConsultationInquiry;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class NewPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_assessment_page_returns_ok_with_the_form_and_consent_line(): void
    {
        $this->get('/book-assessment')
            ->assertOk()
            ->assertSee('Book a free bookkeeping assessment')
            ->assertSeeLivewire(BookAssessment::class)
            ->assertSee('We use your details only to reply to your enquiry.')
            ->assertSee('href="'.route('privacy-policy').'"', false);
    }

    public function test_thank_you_returns_ok_and_is_noindex(): void
    {
        $this->get('/thank-you')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('Thank you, we&#039;ve received your message', false);
    }

    public function test_thank_you_shows_the_booking_message_after_a_booking(): void
    {
        $this->withSession(['enquiry_source' => 'book-assessment'])
            ->get('/thank-you')
            ->assertOk()
            ->assertSee('Thank you, we&#039;ve received your request', false)
            ->assertSee('to arrange your assessment');
    }

    public function test_privacy_policy_is_dated_and_mentions_only_what_the_site_does(): void
    {
        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('Last updated: 8 December 2026')
            ->assertSee('The site uses a session cookie so forms work.')
            ->assertSee('href="mailto:daskapitalltd@gmail.com"', false)
            ->assertDontSee('Google Analytics')
            ->assertDontSee('analytics cookies')
            ->assertDontSee('How long we keep it')
            ->assertDontSee('draft for Das Kapital Limited');
    }

    public function test_an_unknown_url_returns_the_custom_404_in_the_site_layout(): void
    {
        $this->get('/no-such-page')
            ->assertNotFound()
            ->assertSee('We can&#039;t find that page', false)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('href="'.route('book-assessment').'"', false);
    }

    public function test_sitemap_lists_the_booking_and_privacy_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('book-assessment'), false)
            ->assertSee(route('privacy-policy'), false)
            ->assertDontSee('/thank-you', false);
    }

    public function test_a_valid_booking_saves_the_enquiry_and_redirects_to_thank_you(): void
    {
        Mail::fake();

        $this->fillBooking()
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('thank-you'));

        $this->assertDatabaseHas('inquiries', [
            'full_name' => 'Kila Vagi',
            'business_name' => 'Waigani Trading Ltd',
            'phone' => '+675 7000 1234',
            'books_method' => 'Spreadsheets',
            'message' => 'Our books are six months behind.',
            'source_page' => 'book-assessment',
        ]);
        $this->assertSame('book-assessment', session('enquiry_source'));
        Mail::assertQueued(NewConsultationInquiry::class);
    }

    public function test_booking_requires_phone_and_a_listed_books_method_but_not_help_needed(): void
    {
        $this->fillBooking()
            ->set('phone', '')
            ->set('booksMethod', 'Abacus')
            ->set('helpNeeded', '')
            ->call('submit')
            ->assertHasErrors(['phone', 'booksMethod'])
            ->assertHasNoErrors(['helpNeeded'])
            ->assertNoRedirect();

        $this->assertSame(0, Inquiry::count());
    }

    public function test_booking_honeypot_redirects_without_saving(): void
    {
        Mail::fake();

        $this->fillBooking()
            ->set('websiteUrl', 'https://spam.example.com')
            ->call('submit')
            ->assertRedirect(route('thank-you'));

        $this->assertSame(0, Inquiry::count());
        Mail::assertNothingSent();
    }

    public function test_booking_is_rate_limited_per_ip(): void
    {
        RateLimiter::clear('consultation-inquiry:127.0.0.1');
        for ($i = 0; $i < 5; $i++) {
            RateLimiter::hit('consultation-inquiry:127.0.0.1', 300);
        }

        $this->fillBooking()
            ->call('submit')
            ->assertHasErrors(['form'])
            ->assertNoRedirect();

        $this->assertSame(0, Inquiry::count());
    }

    private function fillBooking(): Testable
    {
        return Livewire::test(BookAssessment::class)
            ->set('fullName', 'Kila Vagi')
            ->set('businessName', 'Waigani Trading Ltd')
            ->set('email', 'kila@waiganitrading.com.pg')
            ->set('phone', '+675 7000 1234')
            ->set('booksMethod', 'Spreadsheets')
            ->set('helpNeeded', 'Our books are six months behind.');
    }
}
