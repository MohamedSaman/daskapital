<div class="rounded-2xl border border-rule bg-white p-6 sm:p-8">
    <h2 class="font-serif text-2xl font-medium text-brand-navy">
        Request a Discovery Assessment
    </h2>
    <p class="mt-1.5 text-sm text-slate-600">
        Share your current accounting setup and our Port Moresby team will respond within one business day.
    </p>

    @if($submitted)
        <div role="status" aria-live="polite" class="mt-6 rounded-xl border border-brand-teal/30 bg-brand-teal/5 p-6 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-teal-500/15 text-brand-teal">
                <x-icon name="check" class="h-6 w-6" />
            </div>
            <h3 class="mt-4 font-serif text-xl font-medium">
                Enquiry Sent to Port Moresby Desk
            </h3>
            <p class="mt-2 text-sm text-slate-600">
                Thank you, <strong>{{ $fullName }}</strong>. We have logged your inquiry regarding
                <strong>{{ $serviceTopic }}</strong> and notified <strong>{{ \App\Data\CorporateProfile::EMAIL }}</strong>.
            </p>
            <button
                type="button"
                wire:click="resetInquiryForm"
                class="mt-5 rounded-lg bg-brand-navy px-5 py-2.5 text-xs font-semibold text-white hover:bg-brand-navy-dark cursor-pointer"
            >
                Send Another Inquiry
            </button>
        </div>
    @else
        @include('livewire.partials.consultation-fields', [
            'idPrefix' => 'contact',
            'submitLabel' => 'Send Consultation Request',
            'showCancel' => false,
        ])
    @endif
</div>
