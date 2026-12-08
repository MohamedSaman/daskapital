{{-- One labelled form control with its error message linked by aria-describedby. --}}
@props([
    'id',
    'label',
    'model',
    'error' => null,
    'as' => 'input',
    'type' => 'text',
    'required' => false,
    'autocomplete' => null,
    'inputmode' => null,
    'options' => [],
    'placeholder' => null,
])

@php
    $errorId = $id.'-error';
    $control = 'w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base text-ink sm:text-sm focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep';
@endphp

<div {{ $attributes }}>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-ink">
        {{ $label }}@if($required) <span aria-hidden="true">*</span>@endif
    </label>

    @if($as === 'textarea')
        <textarea
            id="{{ $id }}"
            rows="5"
            wire:model.blur="{{ $model }}"
            @if($required) required @endif
            @if($error) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
            class="{{ $control }}"
        ></textarea>
    @elseif($as === 'select')
        <select
            id="{{ $id }}"
            wire:model.blur="{{ $model }}"
            @if($required) required @endif
            @if($error) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
            class="{{ $control }}"
        >
            <option value="">{{ $placeholder }}</option>
            @foreach($options as $option)
                <option value="{{ $option }}">{{ $option }}</option>
            @endforeach
        </select>
    @else
        <input
            id="{{ $id }}"
            type="{{ $type }}"
            wire:model.blur="{{ $model }}"
            @if($required) required @endif
            @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if($inputmode) inputmode="{{ $inputmode }}" @endif
            @if($error) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
            class="{{ $control }}"
        >
    @endif

    @if($error)
        <p id="{{ $errorId }}" role="alert" class="mt-1 text-xs font-medium text-rose-600">{{ $error }}</p>
    @endif
</div>
