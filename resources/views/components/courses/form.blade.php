
@props(['course'])

<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
/>

<x-form-input
    name="duration"
    label="Duration (Weeks)"
    type="number"
    :value="$course->duration"
    min="1"
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    :value="$course->fee"
    step="0.01"
    min="0"
/>

{{-- Difficulty dropdown --}}
<div class="mb-5">

    <label for="difficulty"
           class="block mb-2 text-sm font-semibold text-[#4A3025]">
        Difficulty
    </label>

    <select
        id="difficulty"
        name="difficulty"
        class="w-full rounded-lg border border-[#D8C9B8] bg-white px-4 py-2.5 text-[#4A3025] focus:outline-none focus:ring-2 focus:ring-[#78845A] focus:border-[#78845A] transition"
    >
        <option value="">Select Difficulty</option>

        <option value="Easy"
            {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>
            Easy
        </option>

        <option value="Medium"
            {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>
            Medium
        </option>

        <option value="Hard"
            {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>
            Hard
        </option>
    </select>

    @error('difficulty')
        <p class="mt-2 text-sm font-medium text-red-700">
            {{ $message }}
        </p>
    @enderror

</div>

{{-- Active checkbox --}}
<div class="mb-5">

    <input type="hidden" name="is_active" value="0">

    <label class="flex items-center gap-3 text-sm font-semibold text-[#4A3025]">

        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="h-4 w-4 accent-[#78845A]"
            {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
        >

        Active

    </label>

    @error('is_active')
        <p class="mt-2 text-sm font-medium text-red-700">
            {{ $message }}
        </p>
    @enderror

</div>
