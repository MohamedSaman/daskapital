<?php

namespace App\Livewire;

use App\Actions\StoreInquiryAction;
use App\Livewire\Concerns\HandlesEnquirySubmission;
use Livewire\Component;

/**
 * The quick booking popup: name and phone only. We call back to arrange the
 * assessment; the full form at /book-assessment stays for anyone who wants
 * to tell us more.
 */
class QuickBooking extends Component
{
    use HandlesEnquirySubmission;

    public string $fullName = '';

    public string $phone = '';

    /** 7 to 15 digits; a leading +, spaces and dashes are allowed. */
    public const PHONE_PATTERN = '/^(?=(?:\D*\d){7,15}\D*$)\+?[\d\s-]+$/';

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:'.self::PHONE_PATTERN],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'fullName' => 'name',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'phone.regex' => 'Enter a phone number with 7 to 15 digits.',
        ];
    }

    public function submit(StoreInquiryAction $storeInquiry): void
    {
        $this->submitEnquiry($storeInquiry, 'quick-booking', fn (array $v) => [
            'service_topic' => 'Free assessment (call back)',
            'full_name' => $v['fullName'],
            'phone' => $v['phone'],
        ]);
    }

    public function render()
    {
        return view('livewire.quick-booking');
    }
}
