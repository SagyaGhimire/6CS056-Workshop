
@props(['name', 'label', 'value' => ''])

<div class="mb-5">

    <label
        for="{{ $name }}"
        class="block mb-2 text-sm font-semibold text-[#4A3025]"
    >
        {{ $label }}
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full rounded-lg border border-[#D8C9B8] bg-white px-4 py-3 text-[#4A3025] focus:outline-none focus:ring-2 focus:ring-[#78845A] focus:border-[#78845A] transition'
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-2 text-sm font-medium text-red-700">
            {{ $message }}
        </p>
    @enderror

</div>
