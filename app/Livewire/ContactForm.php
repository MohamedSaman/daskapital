<?php

namespace App\Livewire;

use App\Actions\StoreInquiryAction;
use App\Livewire\Concerns\HandlesConsultationSubmission;
use Livewire\Component;

class ContactForm extends Component
{
    use HandlesConsultationSubmission;

    public function mount(?string $topic = null): void
    {
        if ($topic) {
            $this->serviceTopic = $topic;
        }
    }

    public function submit(StoreInquiryAction $storeInquiry): void
    {
        $this->submitInquiry($storeInquiry, 'contact-page');
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
