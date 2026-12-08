<?php

namespace App\Actions;

use App\Data\CorporateProfile;
use App\Mail\NewConsultationInquiry;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class StoreInquiryAction
{
    /**
     * Persist a consultation inquiry and queue the notification mail.
     *
     * The enquiry is saved first. A mail failure (queue unavailable, or the
     * mail server failing while QUEUE_CONNECTION=sync sends inside the
     * request) is logged and never reaches the visitor.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Inquiry
    {
        $inquiry = Inquiry::create([
            'service_topic' => $data['service_topic'],
            'full_name' => $data['full_name'],
            'business_name' => ($data['business_name'] ?? null) ?: null,
            'email' => ($data['email'] ?? null) ?: null,
            'phone' => ($data['phone'] ?? null) ?: null,
            'sector' => $data['sector'] ?? null,
            'books_method' => $data['books_method'] ?? null,
            'message' => ($data['message'] ?? null) ?: null,
            'blueprint_config' => $data['blueprint_config'] ?? null,
            'source_page' => $data['source_page'] ?? null,
            'ip_address' => request()->ip(),
            'status' => 'new',
        ]);

        try {
            $recipient = CorporateProfile::setting('email', config('daskapital.email'));
            Mail::to($recipient)->queue(new NewConsultationInquiry($inquiry));
        } catch (Throwable $exception) {
            Log::error('Enquiry saved but notification mail could not be sent or queued.', [
                'inquiry_id' => $inquiry->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return $inquiry;
    }
}
