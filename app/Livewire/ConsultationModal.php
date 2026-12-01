<?php

namespace App\Livewire;

use App\Actions\StoreInquiryAction;
use App\Livewire\Concerns\HandlesConsultationSubmission;
use Livewire\Attributes\On;
use Livewire\Component;

class ConsultationModal extends Component
{
    use HandlesConsultationSubmission;

    /**
     * @param  array<string, mixed>|null  $blueprint
     */
    #[On('open-consultation')]
    public function prepareModal(string $topic = 'Cloud Bookkeeping & Xero Discovery', ?array $blueprint = null): void
    {
        $this->serviceTopic = $topic;
        $this->blueprintConfig = $blueprint;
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
