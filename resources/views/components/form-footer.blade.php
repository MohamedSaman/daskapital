{{-- Honeypot, form-level error, submit button and the consent line shared by every enquiry form. --}}
@props(['prefix', 'button', 'note' => null])

<div class="sr-only" aria-hidden="true">
    <label for="{{ $prefix }}-website-url">Leave this field empty</label>
    <input type="text" id="{{ $prefix }}-website-url" wire:model="websiteUrl" tabindex="-1" autocomplete="off">
</div>

@error('form')
    <p role="alert" class="text-sm font-medium text-rose-600">{{ $message }}</p>
@enderror

<div class="space-y-3 pt-1">
    <button
        type="submit"
        wire:loading.attr="disabled"
        class="inline-flex h-12 items-center rounded-lg bg-brand-primary px-6 text-base font-semibold text-white transition-colors hover:bg-brand-primary-dark disabled:opacity-60 cursor-pointer"
    >
        {{ $button }}
    </button>
    @if($note)
        <p class="text-sm text-slate-600">{{ $note }}</p>
    @endif
    <p class="text-xs text-slate-600">
        We use your details only to reply to your enquiry. See our <a href="{{ route('privacy-policy') }}" class="underline underline-offset-2 hover:text-brand-primary">privacy policy</a>.
    </p>
</div>
