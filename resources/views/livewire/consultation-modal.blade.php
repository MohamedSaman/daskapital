<dialog
    id="consultation-dialog"
    wire:ignore.self
    closedby="any"
    aria-labelledby="inquiry-title"
    class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 text-slate-900 shadow-2xl dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-100"
>
    <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4 dark:border-zinc-800">
        <div>
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brand-teal-deep dark:text-brand-teal">
                Port Moresby Advisory Desk
            </span>
            <h2 id="inquiry-title" class="mt-1 font-serif text-2xl font-medium">
                Talk to DAS KAPITAL LIMITED
            </h2>
        </div>
        <button
            type="button"
            onclick="window.closeNativeModal('consultation-dialog')"
            aria-label="Close modal"
            class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-zinc-800 cursor-pointer"
        >
            <x-icon name="x" class="h-5 w-5" />
        </button>
    </div>

    @if($submitted)
        <div role="status" aria-live="polite" class="py-8 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-teal-500/15 text-brand-teal">
                <x-icon name="check" class="h-6 w-6" />
            </div>
            <h3 class="mt-4 font-serif text-xl font-medium">
                Enquiry Sent to Port Moresby Desk
            </h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-zinc-400">
                Thank you, <strong>{{ $fullName ?: 'Client' }}</strong>. We have logged your request regarding
                <strong>{{ $serviceTopic }}</strong> for <strong>{{ \App\Data\CorporateProfile::EMAIL }}</strong> and will contact you shortly.
            </p>
            <button
                type="button"
                onclick="window.closeNativeModal('consultation-dialog')"
                wire:click="resetInquiryForm"
                class="mt-6 rounded-lg bg-brand-navy px-6 py-2.5 text-xs font-semibold text-white hover:bg-brand-navy-dark cursor-pointer dark:bg-teal-400 dark:text-zinc-950"
            >
                Return to Website
            </button>
        </div>
    @else
        @include('livewire.partials.consultation-fields', [
            'idPrefix' => 'modal',
            'submitLabel' => 'Send Inquiry',
            'showCancel' => true,
        ])
    @endif
</dialog>
