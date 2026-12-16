
<x-layouts.app title="Edit Course">

    {{-- Page Heading --}}
    <div class="mb-8">

        <h1 class="text-3xl font-bold text-[#4A3025]">
            Edit Course
        </h1>

    </div>

    {{-- Course Edit Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-[#E8DFD0] p-6 sm:p-8">

        <form action="{{ route('courses.update', $course) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- Course Form Fields --}}
            <x-courses.form :course="$course" />

            {{-- Form Buttons --}}
            <div class="flex flex-wrap items-center gap-3 border-t border-[#E8DFD0] pt-6 mt-6">

                <x-button type="submit">
                    Update Course
                </x-button>

                <a href="{{ route('courses.show', $course) }}"
                   class="inline-flex items-center justify-center px-5 py-2 rounded-lg font-semibold transition"
                   style="background-color: #78845A; color: #FFFFFF;">
                    Back to Course Details
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
