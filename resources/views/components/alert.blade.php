
@props(['type' => 'success'])

@if(session($type))

    @php
        $alertStyles = [
            'success' => 'bg-[#E5EBD8] text-[#4F6038] border-[#78845A]',
            'error' => 'bg-[#FCE4DF] text-[#8B3528] border-[#C96B5B]',
            'warning' => 'bg-[#FCEBD8] text-[#80552B] border-[#F4B183]',
            'info' => 'bg-[#E5E9DD] text-[#4A3025] border-[#78845A]',
        ];

        $style = $alertStyles[$type] ?? $alertStyles['info'];
    @endphp

    <div class="mb-6 rounded-lg border-l-4 p-4 {{ $style }}"
         role="alert">

        {{ session($type) }}

    </div>

@endif
