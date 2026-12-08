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

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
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
