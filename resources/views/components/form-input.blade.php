
@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-5">

    <label
        for="{{ $name }}"
        class="block mb-2 text-sm font-semibold text-[#4A3025]"
    >
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge([
            'class' => 'w-full rounded-lg border border-[#D8C9B8] bg-white px-4 py-2.5 text-[#4A3025] focus:outline-none focus:ring-2 focus:ring-[#78845A] focus:border-[#78845A] transition'
        ]) }}
    >

    @error($name)
        <p class="mt-2 text-sm font-medium text-red-700">
            {{ $message }}
        </p>
    @enderror

</div>
