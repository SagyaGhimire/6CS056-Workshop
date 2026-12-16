
<x-layouts.app title="Student Details">

    {{-- Page Heading --}}
    <div class="mb-8">

        <h1 class="text-3xl font-bold text-[#4A3025]">
            Student Details
        </h1>

       

    </div>

    {{-- Student Information Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-[#E8DFD0] p-6 sm:p-8">

        {{-- Student Name --}}
        <div class="mb-6">

            <h2 class="text-2xl font-bold text-[#4A3025]">
                {{ $student->name }}
            </h2>

            <p class="text-sm text-[#78845A] mt-2">
                Student ID: #{{ $student->id }}
            </p>

        </div>

        <div class="border-t border-[#E8DFD0] pt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

            {{-- Email --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Email Address
                </h3>

                <p class="text-[#4A3025] break-words">
                    {{ $student->email }}
                </p>
            </div>

            {{-- Phone --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Phone Number
                </h3>

                <p class="text-[#4A3025]">
                    {{ $student->phone }}
                </p>
            </div>

            {{-- Address --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Address
                </h3>

                <p class="text-[#4A3025]">
                    {{ $student->address }}
                </p>
            </div>

            {{-- Date of Birth --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Date of Birth
                </h3>

                <p class="text-[#4A3025]">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </p>
            </div>

            {{-- Age --}}
            <div>
                <h3 class="text-sm font-semibold text-[#78845A] mb-2">
                    Age
                </h3>

                <p class="text-[#4A3025]">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap items-center gap-3 border-t border-[#E8DFD0] pt-6 mt-8">

            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-lg font-semibold transition"
               style="background-color: #F4B183; color: #4A3025;">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-lg font-semibold transition"
               style="background-color: #78845A; color: #FFFFFF;">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>
