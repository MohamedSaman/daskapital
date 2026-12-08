<?php

namespace App\Livewire\Concerns;

use App\Actions\StoreInquiryAction;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Shared by the booking and contact forms: honeypot, rate limit, save and
 * queue the mail, then send the visitor to /thank-you.
 */
trait HandlesEnquirySubmission
{
    /** Honeypot field: must remain empty */
    public string $websiteUrl = '';

    /**
     * @param  callable(array<string, mixed>): array<string, mixed>  $toInquiry  maps validated input to inquiry columns
     */
    protected function submitEnquiry(StoreInquiryAction $storeInquiry, string $sourcePage, callable $toInquiry): void
    {
        // Bots get the same result as people, so they learn nothing.
        if ($this->websiteUrl !== '') {
            $this->redirectToThankYou($sourcePage);

            return;
        }

        $rateLimitKey = 'consultation-inquiry:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            $this->addError('form', "Too many requests. Please wait {$seconds} seconds before trying again.");

            return;
        }

        $validated = $this->validate();
        RateLimiter::hit($rateLimitKey, 300);

        $storeInquiry->execute($toInquiry($validated) + ['source_page' => $sourcePage]);

        $this->redirectToThankYou($sourcePage);
    }

    private function redirectToThankYou(string $sourcePage): void
    {
        session()->flash('enquiry_source', $sourcePage);
        $this->redirectRoute('thank-you');
    }
}
