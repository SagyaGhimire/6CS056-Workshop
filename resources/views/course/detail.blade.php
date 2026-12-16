
<x-layouts.app title="Course Details">

    {{-- Page heading --}}
    <div class="mb-8">

        <h1 class="text-3xl font-bold text-[#4A3025]">
            Course Details
        </h1>

    </div>

    {{-- Course Information Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-[#E8DFD0] p-6 sm:p-8">

        {{-- Course Name and Status --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <h2 class="text-2xl font-bold text-[#4A3025]">
                {{ $course->name }}
            </h2>

            <span class="inline-flex w-fit text-sm font-semibold px-4 py-2 rounded-full {{ $course->is_active ? 'bg-[#E5EBD8] text-[#4F6038]' : 'bg-[#FCE4DF] text-[#8B3528]' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>

        </div>

        <div class="border-t border-[#E8DFD0] pt-6 space-y-6">

            {{-- Description --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Description
                </h3>

                <p class="text-[#4A3025] leading-relaxed">
                    {{ $course->description ?: 'No description provided.' }}
                </p>
            </div>

            {{-- Duration --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Duration
                </h3>

                <p class="text-[#4A3025]">
                    {{ $course->duration }} weeks
                </p>
            </div>

            {{-- Fee --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Course Fee
                </h3>

                <p class="text-[#4A3025]">
                    {{ number_format((float) $course->fee, 2) }}
                </p>
            </div>

            {{-- Difficulty --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Difficulty
                </h3>

                <p class="text-[#4A3025]">
                    {{ $course->difficulty }}
                </p>
            </div>

        </div>

        
{{-- Action Buttons --}}
<div class="flex flex-wrap items-center gap-3 border-t border-[#E8DFD0] pt-6 mt-8">

    <a href="{{ route('courses.edit', $course) }}"
       class="inline-flex items-center justify-center px-5 py-3 rounded-lg font-semibold transition"
       style="background-color: #F4B183; color: #4A3025;">
        Edit Course
    </a>

    <a href="{{ route('courses.index') }}"
       class="inline-flex items-center justify-center px-5 py-3 rounded-lg font-semibold transition"
       style="background-color: #78845A; color: #FFFFFF;">
        Back to Courses
    </a>

</div>


    </div>

</x-layouts.app>
