
<x-layouts.app title="Create Course">

    {{-- Page Heading --}}
    <div class="mb-8">

        <h1 class="text-3xl font-bold text-[#4A3025]">
            Create Course
        </h1>

    </div>

    {{-- Course Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-[#E8DFD0] p-6 sm:p-8">

        <form action="{{ route('courses.store') }}" method="POST">

            @csrf

            {{-- Course Form Fields --}}
            <x-courses.form :course="new \App\Models\Course()" />

            {{-- Form Buttons --}}
            <div class="flex flex-wrap items-center gap-3 border-t border-[#E8DFD0] pt-6 mt-6">

                <x-button type="submit">
                    Create Course
                </x-button>

                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2 rounded-lg font-semibold transition"
                   style="background-color: #78845A; color: #FFFFFF;">
                    Back to Courses
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
