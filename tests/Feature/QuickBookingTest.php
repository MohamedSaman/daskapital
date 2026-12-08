<?php

namespace Tests\Feature;

use App\Livewire\QuickBooking;
use App\Mail\NewConsultationInquiry;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class QuickBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_popup_is_in_the_layout_and_booking_buttons_open_it_with_a_page_fallback(): void
    {
        $response = $this->get('/')->assertOk();

        $response
            ->assertSee('<dialog', false)
            ->assertSee('id="quick-booking"', false)
            ->assertSee('aria-labelledby="quick-booking-title"', false)
            ->assertSeeLivewire(QuickBooking::class)
            ->assertSee('Call me back')
            ->assertSee('We use your details only to reply to your enquiry.')
            ->assertSee('Use the full booking form');

        // Every marked button still links to the booking page.
        $html = $response->getContent();
        preg_match_all('/<a\s+href="([^"]+)" data-quick-booking/', $html, $matches);
        $this->assertGreaterThanOrEqual(4, count($matches[1]));
        $this->assertSame([route('book-assessment')], array_values(array_unique($matches[1])));
    }

    public function test_the_popup_is_not_rendered_on_the_booking_page(): void
    {
        $this->get('/book-assessment')
            ->assertOk()
            ->assertDontSee('id="quick-booking"', false)
            ->assertDontSeeLivewire(QuickBooking::class);
    }

    public function test_the_full_form_link_in_the_popup_does_not_reopen_it(): void
    {
        $html = $this->get('/about')->getContent();

        $this->assertMatchesRegularExpression(
            '/<a href="'.preg_quote(route('book-assessment'), '/').'" class="[^"]*">Use the full booking form<\/a>/',
            $html
        );
    }

    public function test_a_name_and_phone_save_the_enquiry_and_redirect_to_thank_you(): void
    {
        Mail::fake();

        Livewire::test(QuickBooking::class)
            ->set('fullName', 'Kila Vagi')
            ->set('phone', '+675 7000 1234')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('thank-you'));

        $this->assertDatabaseHas('inquiries', [
            'service_topic' => 'Free assessment (call back)',
            'full_name' => 'Kila Vagi',
            'phone' => '+675 7000 1234',
            'business_name' => null,
            'email' => null,
            'source_page' => 'quick-booking',
        ]);
        $this->assertSame('quick-booking', session('enquiry_source'));

        Mail::assertQueued(NewConsultationInquiry::class, function (NewConsultationInquiry $mail) {
            $envelope = $mail->envelope();

            return $envelope->replyTo === []
                && str_ends_with($envelope->subject, '— Kila Vagi')
                && str_contains($mail->render(), 'Not provided');
        });
    }

    public function test_name_and_phone_are_required(): void
    {
        Livewire::test(QuickBooking::class)
            ->call('submit')
            ->assertHasErrors(['fullName' => 'required', 'phone' => 'required'])
            ->assertNoRedirect();

        $this->assertSame(0, Inquiry::count());
    }

    public function test_phone_input_is_tel_with_tel_keyboard_and_16px_text_on_mobile(): void
    {
        $html = $this->get('/')->getContent();

        preg_match('/<input\s+id="quick-phone"[^>]*>/', $html, $input);
        $this->assertNotEmpty($input);
        $this->assertStringContainsString('type="tel"', $input[0]);
        $this->assertStringContainsString('inputmode="tel"', $input[0]);
        $this->assertStringContainsString('autocomplete="tel"', $input[0]);
        // text-base (16px) below 640px stops iOS zooming in on focus; sm:text-sm from 640px.
        $this->assertMatchesRegularExpression('/class="[^"]*(?<![:\w-])text-base [^"]*sm:text-sm/', $input[0]);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function validPhones(): array
    {
        return [
            '7 digits' => ['7000123'],
            '15 digits' => ['123456789012345'],
            'plus and spaces' => ['+675 7000 1234'],
            'dashes' => ['675-7000-1234'],
            'plus, spaces and dashes' => ['+675 7000-1234'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidPhones(): array
    {
        return [
            '6 digits' => ['700 012'],
            '16 digits' => ['1234567890123456'],
            'letters' => ['+675 7000 ABCD'],
            'brackets' => ['(675) 7000 1234'],
            'dots' => ['675.7000.1234'],
            'plus not at the start' => ['675+70001234'],
            'only symbols' => ['+ - - -'],
        ];
    }

    #[DataProvider('validPhones')]
    public function test_phone_accepts_7_to_15_digits_with_plus_spaces_and_dashes(string $phone): void
    {
        Mail::fake();

        Livewire::test(QuickBooking::class)
            ->set('fullName', 'Kila Vagi')
            ->set('phone', $phone)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('thank-you'));
    }

    #[DataProvider('invalidPhones')]
    public function test_phone_rejects_anything_else(string $phone): void
    {
        Livewire::test(QuickBooking::class)
            ->set('fullName', 'Kila Vagi')
            ->set('phone', $phone)
            ->call('submit')
            ->assertHasErrors(['phone' => 'regex'])
            ->assertSee('Enter a phone number with 7 to 15 digits.')
            ->assertNoRedirect();

        $this->assertSame(0, Inquiry::count());
    }

    public function test_honeypot_redirects_without_saving(): void
    {
        Mail::fake();

        Livewire::test(QuickBooking::class)
            ->set('fullName', 'Kila Vagi')
            ->set('phone', '+675 7000 1234')
            ->set('websiteUrl', 'https://spam.example.com')
            ->call('submit')
            ->assertRedirect(route('thank-you'));

        $this->assertSame(0, Inquiry::count());
        Mail::assertNothingSent();
    }

    public function test_it_shares_the_enquiry_rate_limit(): void
    {
        RateLimiter::clear('consultation-inquiry:127.0.0.1');
        for ($i = 0; $i < 5; $i++) {
            RateLimiter::hit('consultation-inquiry:127.0.0.1', 300);
        }

        Livewire::test(QuickBooking::class)
            ->set('fullName', 'Kila Vagi')
            ->set('phone', '+675 7000 1234')
            ->call('submit')
            ->assertHasErrors(['form'])
            ->assertNoRedirect();

        $this->assertSame(0, Inquiry::count());
    }

    public function test_thank_you_shows_the_booking_message_after_a_quick_booking(): void
    {
        $this->withSession(['enquiry_source' => 'quick-booking'])
            ->get('/thank-you')
            ->assertOk()
            ->assertSee('Thank you, we&#039;ve received your request', false)
            ->assertSee('to arrange your assessment');
    }
}
