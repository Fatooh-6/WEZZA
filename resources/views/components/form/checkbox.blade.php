@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'error' => null,
])

@php
    $hasError = $error || ($errors->has($name) ?? false);
@endphp

<div class="flex items-start">
    <div class="flex h-5 items-center">
        <input 
            type="checkbox"
            name="{{ $name }}"
            id="{{ $name }}"
            value="{{ $value }}"
            {{ $checked || old($name) ? 'checked' : '' }}
            {{ $attributes->merge(['class' => 'h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 transition-colors duration-200']) }}
        >
    </div>
    @if($label)
        <div class="ltr:ml-3 rtl:mr-3">
            <label for="{{ $name }}" class="text-sm text-gray-700">
                {{ $label }}
            </label>
            @if($hasError)
                <p class="text-sm text-red-600">{{ $error ?? $errors->first($name) }}</p>
            @endif
        </div>
    @endif
</div>
