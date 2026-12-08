<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class NewConsultationInquiry extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** Attempts on a real queue worker. The sync queue runs once. */
    public int $tries = 3;

    /** @var array<int, int> Seconds to wait between attempts on a real queue worker. */
    public array $backoff = [60, 300];

    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Website Consultation Inquiry: '.$this->inquiry->service_topic.' — '.($this->inquiry->business_name ?: $this->inquiry->full_name),
            // The quick booking popup collects no email, so there may be no one to reply to.
            replyTo: $this->inquiry->email ? [$this->inquiry->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-consultation-inquiry',
        );
    }

    /**
     * Called when the mail fails for the last time: after every retry on a
     * real queue, or straight away on the sync queue. The enquiry is already
     * saved, so the failure is only logged.
     */
    public function failed(Throwable $exception): void
    {
        Log::error('Enquiry notification mail failed.', [
            'inquiry_id' => $this->inquiry->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
