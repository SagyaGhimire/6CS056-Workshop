
@props([
    'type' => 'button',
    'variant' => 'primary'
])

@php
    $buttonStyles = [
        'primary' => 'bg-[#F4B183] text-[#4A3025] hover:bg-[#E8A16F]',
        'secondary' => 'bg-[#78845A] text-white hover:bg-[#657348]',
        'danger' => 'bg-[#A94438] text-white hover:bg-[#8F382F]',
    ];

    $style = $buttonStyles[$variant] ?? $buttonStyles['primary'];
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center px-5 py-2 rounded-lg font-semibold shadow-sm transition ' . $style
    ]) }}
>
    {{ $slot }}
</button>
