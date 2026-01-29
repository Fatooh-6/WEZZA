@props([
    'hover' => false,
    'padding' => true,
])

@php
    $classes = 'bg-white rounded-xl shadow-soft overflow-hidden';
    if ($hover) {
        $classes .= ' transition-all duration-300 hover:shadow-soft-lg hover:-translate-y-1';
    }
    if ($padding) {
        $classes .= ' p-6';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
