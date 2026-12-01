<?php

namespace App\Actions;

use App\Data\CorporateProfile;
use App\Mail\NewConsultationInquiry;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Mail;

class StoreInquiryAction
{
    /**
     * Persist a consultation inquiry and send notification mail.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Inquiry
    {
        $inquiry = Inquiry::create([
            'service_topic' => $data['service_topic'],
            'full_name' => $data['full_name'],
            'business_name' => $data['business_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?: null,
            'sector' => $data['sector'],
            'message' => $data['message'] ?: null,
            'blueprint_config' => $data['blueprint_config'] ?? null,
            'source_page' => $data['source_page'] ?? null,
            'ip_address' => request()->ip(),
            'status' => 'new',
        ]);

        $recipient = CorporateProfile::setting('email', config('daskapital.email'));
        Mail::to($recipient)->send(new NewConsultationInquiry($inquiry));

        return $inquiry;
    }
}
