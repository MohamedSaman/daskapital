<?php

namespace App\Livewire;

use App\Actions\StoreInquiryAction;
use App\Livewire\Concerns\HandlesConsultationSubmission;
use Livewire\Attributes\On;
use Livewire\Component;

class ConsultationModal extends Component
{
    use HandlesConsultationSubmission;

    #[On('open-consultation')]
    public function prepareModal(string $topic = 'Cloud Bookkeeping & Xero Discovery'): void
    {
        $this->serviceTopic = $topic;
        $this->submitted = false;
        $this->resetValidation();
    }

    public function submit(StoreInquiryAction $storeInquiry): void
    {
        $this->submitInquiry($storeInquiry, 'consultation-modal');
    }

    public function render()
    {
        return view('livewire.consultation-modal');
    }
}
