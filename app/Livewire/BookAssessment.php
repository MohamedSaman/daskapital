<?php

namespace App\Livewire;

use App\Actions\StoreInquiryAction;
use App\Livewire\Concerns\HandlesEnquirySubmission;
use Illuminate\Validation\Rule;
use Livewire\Component;

class BookAssessment extends Component
{
    use HandlesEnquirySubmission;

    public const BOOKS_METHODS = ['Spreadsheets', 'Paper records', 'Xero, MYOB, QuickBooks or Zoho', 'Other accounting software', 'Not sure'];

    public string $fullName = '';

    public string $businessName = '';

    public string $email = '';

    public string $phone = '';

    public string $booksMethod = '';

    public string $helpNeeded = '';

    /**
     * Phone is required: we call to arrange the assessment.
     *
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'min:2', 'max:120'],
            'businessName' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'booksMethod' => ['required', Rule::in(self::BOOKS_METHODS)],
            'helpNeeded' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'fullName' => 'name',
            'businessName' => 'business name',
            'booksMethod' => 'how you keep your books',
            'helpNeeded' => 'what you need help with',
        ];
    }

    public function submit(StoreInquiryAction $storeInquiry): void
    {
        $this->submitEnquiry($storeInquiry, 'book-assessment', fn (array $v) => [
            'service_topic' => 'Free assessment',
            'full_name' => $v['fullName'],
            'business_name' => $v['businessName'],
            'email' => $v['email'],
            'phone' => $v['phone'],
            'books_method' => $v['booksMethod'],
            'message' => $v['helpNeeded'],
        ]);
    }

    public function render()
    {
        return view('livewire.book-assessment', ['booksMethods' => self::BOOKS_METHODS]);
    }
}
