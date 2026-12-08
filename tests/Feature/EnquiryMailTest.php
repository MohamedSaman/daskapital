<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Mail\NewConsultationInquiry;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Mockery;
use RuntimeException;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Tests\TestCase;

class EnquiryMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_enquiry_mail_is_queued_rather_than_sent_in_the_request(): void
    {
        Mail::fake();

        $this->submitContactForm()->assertRedirect(route('thank-you'));

        Mail::assertQueued(NewConsultationInquiry::class);
        Mail::assertNotSent(NewConsultationInquiry::class);
    }

    public function test_with_a_database_queue_the_mail_waits_in_the_jobs_table(): void
    {
        config(['queue.default' => 'database']);

        $this->submitContactForm()
            ->assertHasNoErrors()
            ->assertRedirect(route('thank-you'));

        $this->assertSame(1, Inquiry::count());
        $this->assertSame(1, DB::table('jobs')->count());
        $this->assertStringContainsString('SendQueuedMailable', DB::table('jobs')->value('payload'));
    }

    public function test_with_the_sync_queue_a_mail_server_failure_is_logged_and_the_visitor_sees_success(): void
    {
        config(['queue.default' => 'sync']);
        $this->useFailingMailer();
        Log::spy();

        $this->submitContactForm()
            ->assertHasNoErrors()
            ->assertRedirect(route('thank-you'));

        $inquiry = Inquiry::sole();
        $this->assertSame('Kila Vagi', $inquiry->full_name);

        Log::shouldHaveReceived('error')
            ->with('Enquiry saved but notification mail could not be sent or queued.', Mockery::on(
                fn (array $context) => $context['inquiry_id'] === $inquiry->id
                    && str_contains($context['error'], 'Connection refused')
            ))
            ->once();
    }

    public function test_when_the_queue_is_unavailable_the_failure_is_logged_and_the_visitor_sees_success(): void
    {
        config(['queue.default' => 'database']);
        Schema::drop('jobs');
        Log::spy();

        $this->submitContactForm()
            ->assertHasNoErrors()
            ->assertRedirect(route('thank-you'));

        $this->assertSame(1, Inquiry::count());

        Log::shouldHaveReceived('error')
            ->with('Enquiry saved but notification mail could not be sent or queued.', Mockery::type('array'))
            ->once();
    }

    public function test_final_failure_on_a_queue_worker_is_logged(): void
    {
        Log::spy();
        $inquiry = Inquiry::create([
            'service_topic' => 'Xero Migration',
            'full_name' => 'Maria Gere',
            'business_name' => 'NCD Logistics',
            'email' => 'maria@ncdlogistics.com.pg',
            'sector' => 'Import & Export Businesses',
            'status' => 'new',
        ]);

        (new NewConsultationInquiry($inquiry))->failed(new RuntimeException('SMTP timeout'));

        Log::shouldHaveReceived('error')
            ->with('Enquiry notification mail failed.', ['inquiry_id' => $inquiry->id, 'error' => 'SMTP timeout'])
            ->once();
    }

    public function test_mail_header_is_plain_sentence_case_text(): void
    {
        $inquiry = Inquiry::create([
            'service_topic' => 'Xero Migration',
            'full_name' => 'Maria Gere',
            'business_name' => 'NCD Logistics',
            'email' => 'maria@ncdlogistics.com.pg',
            'sector' => 'Import & Export Businesses',
            'status' => 'new',
        ]);

        $html = (new NewConsultationInquiry($inquiry))->render();

        $this->assertMatchesRegularExpression('/<p style="font-size: 14px; font-weight: 600; color: [^;]+; margin: 0 0 8px;">\s*Das Kapital Limited\s*<\/p>/', $html);
        $this->assertDoesNotMatchRegularExpression('/letter-spacing[^>]*>\s*Das Kapital/', $html);
    }

    private function submitContactForm(): Testable
    {
        return Livewire::test(ContactForm::class)
            ->set('fullName', 'Kila Vagi')
            ->set('businessName', 'Waigani Trading Ltd')
            ->set('email', 'kila@waiganitrading.com.pg')
            ->set('message', 'Looking to move from Excel to Xero.')
            ->call('submit');
    }

    /**
     * Point the default mailer at a transport that always fails, as a down
     * mail server would.
     */
    private function useFailingMailer(): void
    {
        Mail::extend('failing', fn () => new class extends AbstractTransport
        {
            protected function doSend(SentMessage $message): void
            {
                throw new TransportException('Connection refused');
            }

            public function __toString(): string
            {
                return 'failing://';
            }
        });

        config([
            'mail.mailers.failing' => ['transport' => 'failing'],
            'mail.default' => 'failing',
        ]);
        Mail::forgetMailers();
    }
}
