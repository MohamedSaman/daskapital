<?php

namespace App\Livewire\Concerns;

use App\Actions\StoreInquiryAction;
use App\Data\CorporateProfile;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Computed;

trait HandlesConsultationSubmission
{
    public string $serviceTopic = 'Cloud Bookkeeping & Xero Discovery';

    public string $fullName = '';

    public string $businessName = '';

    public string $email = '';

    public string $phone = '';

    public string $sector = 'Retail, Trade & Services';

    public string $message = '';

    /** @var array<string, mixed>|null */
    public ?array $blueprintConfig = null;

    /** Honeypot field: must remain empty */
    public string $websiteUrl = '';

    public bool $submitted = false;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'serviceTopic' => ['required', 'string', 'max:200'],
            'fullName' => ['required', 'string', 'min:2', 'max:120'],
            'businessName' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'sector' => ['required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return ['sector' => 'industry'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function sectorOptions(): array
    {
        return CorporateProfile::sectors();
    }

    protected function submitInquiry(StoreInquiryAction $storeInquiry, string $sourcePage): void
    {
        // Silently succeed on honeypot trigger to avoid tipping off bots
        if ($this->websiteUrl !== '') {
            $this->submitted = true;

            return;
        }

        $rateLimitKey = 'consultation-inquiry:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            $this->addError('serviceTopic', "Too many requests. Please wait {$seconds} seconds before trying again.");

            return;
        }

        $validated = $this->validate();
        RateLimiter::hit($rateLimitKey, 300);

        $storeInquiry->execute([
            'service_topic' => $validated['serviceTopic'],
            'full_name' => $validated['fullName'],
            'business_name' => $validated['businessName'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'sector' => $validated['sector'],
            'message' => $validated['message'],
            'blueprint_config' => $this->blueprintConfig,
            'source_page' => $sourcePage,
        ]);

        $this->submitted = true;
    }

    public function resetInquiryForm(): void
    {
        $this->reset(['fullName', 'businessName', 'email', 'phone', 'message', 'blueprintConfig', 'websiteUrl', 'submitted']);
        $this->sector = 'Retail, Trade & Services';
        $this->resetValidation();
    }
}
