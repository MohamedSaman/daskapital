@props([
    'idPrefix' => 'modal',
    'submitLabel' => 'Send Inquiry',
    'showCancel' => true,
])

<form wire:submit="submit" class="mt-5 space-y-4" novalidate>
    {{-- Accessible Honeypot field --}}
    <div class="sr-only" aria-hidden="true">
        <label for="{{ $idPrefix }}-website-url">Leave this field empty</label>
        <input type="text" id="{{ $idPrefix }}-website-url" wire:model="websiteUrl" tabindex="-1" autocomplete="off">
    </div>

    <div>
        <label for="{{ $idPrefix }}-topic" class="mb-1 block text-xs font-semibold uppercase tracking-wider">
            Service / Topic <span aria-hidden="true">*</span>
        </label>
        <input
            id="{{ $idPrefix }}-topic"
            type="text"
            required
            wire:model.blur="serviceTopic"
            enterkeyhint="next"
            @error('serviceTopic') aria-invalid="true" aria-describedby="{{ $idPrefix }}-topic-error" @enderror
            class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
        >
        @error('serviceTopic')
            <p id="{{ $idPrefix }}-topic-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    @if(!empty($this->blueprintConfig))
        <div class="rounded-xl border border-brand-teal/35 bg-brand-teal/5 px-3.5 py-2.5 text-xs text-slate-700 dark:border-teal-400/25 dark:bg-teal-950/20 dark:text-zinc-300">
            <span class="font-semibold text-brand-navy dark:text-teal-300">Attached Blueprint:</span>
            {{ $this->blueprintConfig['tierLabel'] ?? '' }} &middot;
            {{ $this->blueprintConfig['cadenceLabel'] ?? '' }} &middot;
            {{ $this->blueprintConfig['aiName'] ?? '' }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="{{ $idPrefix }}-full-name" class="mb-1 block text-xs font-medium">
                Your Name <span aria-hidden="true">*</span>
            </label>
            <input
                id="{{ $idPrefix }}-full-name"
                type="text"
                required
                autocomplete="name"
                enterkeyhint="next"
                placeholder="Full Name"
                wire:model.blur="fullName"
                @error('fullName') aria-invalid="true" aria-describedby="{{ $idPrefix }}-full-name-error" @enderror
                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            >
            @error('fullName')
                <p id="{{ $idPrefix }}-full-name-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="{{ $idPrefix }}-business-name" class="mb-1 block text-xs font-medium">
                Business / Organisation <span aria-hidden="true">*</span>
            </label>
            <input
                id="{{ $idPrefix }}-business-name"
                type="text"
                required
                autocomplete="organization"
                enterkeyhint="next"
                placeholder="Company Name"
                wire:model.blur="businessName"
                @error('businessName') aria-invalid="true" aria-describedby="{{ $idPrefix }}-business-name-error" @enderror
                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            >
            @error('businessName')
                <p id="{{ $idPrefix }}-business-name-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="{{ $idPrefix }}-email" class="mb-1 block text-xs font-medium">
                Email Address <span aria-hidden="true">*</span>
            </label>
            <input
                id="{{ $idPrefix }}-email"
                type="email"
                required
                autocomplete="email"
                autocorrect="off"
                autocapitalize="none"
                spellcheck="false"
                enterkeyhint="next"
                placeholder="you@company.com.pg"
                wire:model.blur="email"
                @error('email') aria-invalid="true" aria-describedby="{{ $idPrefix }}-email-error" @enderror
                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            >
            @error('email')
                <p id="{{ $idPrefix }}-email-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="{{ $idPrefix }}-phone" class="mb-1 block text-xs font-medium">
                Phone Number
            </label>
            <input
                id="{{ $idPrefix }}-phone"
                type="tel"
                inputmode="tel"
                autocomplete="tel"
                enterkeyhint="next"
                placeholder="+675 ..."
                wire:model.blur="phone"
                @error('phone') aria-invalid="true" aria-describedby="{{ $idPrefix }}-phone-error" @enderror
                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            >
            @error('phone')
                <p id="{{ $idPrefix }}-phone-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="{{ $idPrefix }}-sector" class="mb-1 block text-xs font-medium">
            Sector <span aria-hidden="true">*</span>
        </label>
        <select
            id="{{ $idPrefix }}-sector"
            required
            wire:model="sector"
            @error('sector') aria-invalid="true" aria-describedby="{{ $idPrefix }}-sector-error" @enderror
            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
        >
            @foreach($this->sectorOptions as $sec)
                <option value="{{ $sec['name'] }}">{{ $sec['name'] }}</option>
            @endforeach
        </select>
        @error('sector')
            <p id="{{ $idPrefix }}-sector-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="{{ $idPrefix }}-message" class="mb-1 block text-xs font-medium">
            Current Accounting Setup &amp; Goals
        </label>
        <textarea
            id="{{ $idPrefix }}-message"
            rows="3"
            enterkeyhint="done"
            placeholder="Let us know if you already use Xero or need migration from spreadsheets/legacy software..."
            wire:model.blur="message"
            @error('message') aria-invalid="true" aria-describedby="{{ $idPrefix }}-message-error" @enderror
            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
        ></textarea>
        @error('message')
            <p id="{{ $idPrefix }}-message-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end gap-3 pt-2">
        @if($showCancel)
            <button
                type="button"
                onclick="window.closeNativeModal('consultation-dialog')"
                class="rounded-lg border border-slate-300 px-4 py-2.5 text-xs font-semibold hover:bg-slate-100 cursor-pointer dark:border-zinc-700 dark:hover:bg-zinc-900"
            >
                Cancel
            </button>
        @endif
        <button
            type="submit"
            wire:loading.attr="disabled"
            class="inline-flex items-center gap-1.5 rounded-lg bg-brand-navy px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-brand-navy-dark disabled:opacity-60 cursor-pointer dark:bg-teal-400 dark:text-zinc-950 dark:hover:bg-teal-300"
        >
            <x-icon name="send" class="h-3.5 w-3.5" />
            <span wire:loading.remove wire:target="submit">{{ $submitLabel }}</span>
            <span wire:loading wire:target="submit">Sending...</span>
        </button>
    </div>
</form>
