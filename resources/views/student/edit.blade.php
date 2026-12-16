
<x-layouts.app title="Edit Student">

    {{-- Page Heading --}}
    <div class="mb-8">

        <h1 class="text-3xl font-bold text-[#4A3025]">
            Edit Student
        </h1>

    </div>

    {{-- Student Edit Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-[#E8DFD0] p-6 sm:p-8">

        <form action="{{ route('students.update', $student) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- Student Form Fields --}}
            <x-students.form :student="$student" />

            {{-- Form Buttons --}}
            <div class="flex flex-wrap items-center gap-3 border-t border-[#E8DFD0] pt-6 mt-6">

                <x-button type="submit">
                    Update Student
                </x-button>

                <a href="{{ route('students.show', $student) }}"
                   class="inline-flex items-center justify-center px-5 py-2 rounded-lg font-semibold transition"
                   style="background-color: #78845A; color: #FFFFFF;">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
