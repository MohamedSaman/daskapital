<?php

namespace App\Livewire;

use App\Actions\StoreInquiryAction;
use App\Livewire\Concerns\HandlesEnquirySubmission;
use Livewire\Component;

class ContactForm extends Component
{
    use HandlesEnquirySubmission;

    public string $fullName = '';

    public string $businessName = '';

    public string $email = '';

    public string $phone = '';

    public string $message = '';

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'min:2', 'max:120'],
            'businessName' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return ['fullName' => 'name', 'businessName' => 'business name'];
    }

    public function submit(StoreInquiryAction $storeInquiry): void
    {
        $this->submitEnquiry($storeInquiry, 'contact-page', fn (array $v) => [
            'service_topic' => 'Contact message',
            'full_name' => $v['fullName'],
            'business_name' => $v['businessName'],
            'email' => $v['email'],
            'phone' => $v['phone'],
            'message' => $v['message'],
        ]);
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
