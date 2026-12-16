
<x-layouts.app title="Courses">

    {{-- Page heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-[#4A3025]">
                Courses
            </h1>

           x
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center bg-[#F4B183] text-[#4A3025] px-5 py-3 rounded-lg font-semibold hover:bg-[#E8A16F] transition shadow-sm">
            + Create New Course
        </a>

    </div>

    
    {{-- Course Search --}}
    <div
        style="background: #FFFFFF; padding: 24px; margin-bottom: 32px; border: 1px solid #E8DFD0; border-radius: 14px; box-shadow: 0 2px 8px rgba(74, 48, 37, 0.05); box-sizing: border-box; width: 100%;"
    >

        <label
            for="course-search"
            style="display: block; margin-bottom: 12px; font-size: 15px; font-weight: 600; color: #4A3025;"
        >
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            data-search-url="{{ route('courses.search') }}"
            data-course-url="{{ url('/courses') }}"
            data-csrf-token="{{ csrf_token() }}"
            style="display: block; width: 100%; height: 48px; box-sizing: border-box; padding: 0 15px; border: 1px solid #D8C9B8; border-radius: 9px; background: #FDFBF7; color: #4A3025; font-size: 15px; outline: none;"
        >

    </div>


    {{-- Course Results --}}
    <div id="course-results"
         class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @forelse($courses as $course)

            <div class="bg-white rounded-xl shadow-sm border border-[#E8DFD0] p-6 hover:shadow-md transition">

                <div class="flex items-start justify-between gap-3 mb-4">

                    <h2 class="text-xl font-bold text-[#4A3025]">
                        {{ $course->name }}
                    </h2>

                    <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $course->is_active ? 'bg-[#E5EBD8] text-[#4F6038]' : 'bg-[#FCE4DF] text-[#8B3528]' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>

                </div>

                <p class="text-[#6B6259] mb-4">
                    {{ $course->description }}
                </p>

                <div class="space-y-2 text-sm text-[#4A3025] mb-6">

                    <p>
                        <span class="font-semibold">Duration:</span>
                        {{ $course->duration }} weeks
                    </p>

                    <p>
                        <span class="font-semibold">Fee:</span>
                        {{ $course->fee }}
                    </p>

                    <p>
                        <span class="font-semibold">Difficulty:</span>
                        {{ $course->difficulty }}
                    </p>

                </div>

                <div class="flex flex-wrap items-center gap-3 border-t border-[#E8DFD0] pt-4">

                    <a href="{{ route('courses.show', $course) }}"
                       class="text-[#78845A] font-semibold hover:text-[#4A3025] transition">
                        View
                    </a>

                    <a href="{{ route('courses.edit', $course) }}"
                       class="text-[#A5683F] font-semibold hover:text-[#4A3025] transition">
                        Edit
                    </a>

                    <x-delete-form
                        :action="route('courses.destroy', $course)"
                    />

                </div>

            </div>

        @empty

            <p class="col-span-full bg-white p-6 rounded-xl text-center text-[#6B6259] border border-[#E8DFD0]">
                No courses found.
            </p>

        @endforelse

    </div>

    {{-- Course Search JavaScript --}}
    <script>

        // Get HTML elements
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        // Get Laravel values from HTML data attributes
        const searchUrl = searchInput.dataset.searchUrl;
        const courseUrl = searchInput.dataset.courseUrl;
        const csrfToken = searchInput.dataset.csrfToken;

        // Store the search timer
        let searchTimeout;

        // Store the current request controller
        let courseController = null;

        // Search courses using Fetch API
        async function searchCourses(search) {

            // Cancel the previous request
            if (courseController) {
                courseController.abort();
            }

            // Create a new AbortController
            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            const url = `${searchUrl}?${params.toString()}`;

            try {

                // Send Fetch request
                const response = await fetch(url, {
                    signal: courseController.signal
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                // Convert response into JSON
                const courses = await response.json();

                // Display message if no courses are found
                if (courses.length === 0) {

                    courseResults.innerHTML =
                        '<p class="col-span-full bg-white p-6 rounded-xl text-center text-[#6B6259] border border-[#E8DFD0]">No courses found.</p>';

                    return;
                }

                // Display matching courses
                courseResults.innerHTML = courses
                    .map(course => buildCourseCard(course))
                    .join('');

            } catch (error) {

                // Handle cancelled requests separately
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle genuine errors
                console.error('Search error:', error);

                courseResults.innerHTML =
                    '<p class="col-span-full bg-white p-6 rounded-xl text-center text-red-700">Something went wrong while searching courses.</p>';

            }
        }

        // Build HTML for one course
        function buildCourseCard(course) {

            const escapeHTML = (value) => {
                return String(value ?? '').replace(/[&<>"']/g, character => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                })[character]);
            };

            return `
                <div class="bg-white rounded-xl shadow-sm border border-[#E8DFD0] p-6 hover:shadow-md transition">

                    <div class="flex items-start justify-between gap-3 mb-4">

                        <h2 class="text-xl font-bold text-[#4A3025]">
                            ${escapeHTML(course.name)}
                        </h2>

                        <span class="text-xs font-semibold px-3 py-1 rounded-full ${course.is_active ? 'bg-[#E5EBD8] text-[#4F6038]' : 'bg-[#FCE4DF] text-[#8B3528]'}">
                            ${course.is_active ? 'Active' : 'Inactive'}
                        </span>

                    </div>

                    <p class="text-[#6B6259] mb-4">
                        ${escapeHTML(course.description)}
                    </p>

                    <div class="space-y-2 text-sm text-[#4A3025] mb-6">

                        <p>
                            <span class="font-semibold">Duration:</span>
                            ${escapeHTML(course.duration)} weeks
                        </p>

                        <p>
                            <span class="font-semibold">Fee:</span>
                            ${Number(course.fee).toFixed(2)}
                        </p>

                        <p>
                            <span class="font-semibold">Difficulty:</span>
                            ${escapeHTML(course.difficulty)}
                        </p>

                    </div>

                    <div class="flex flex-wrap items-center gap-3 border-t border-[#E8DFD0] pt-4">

                        <a href="${courseUrl}/${course.id}"
                           class="text-[#78845A] font-semibold hover:text-[#4A3025] transition">
                            View
                        </a>

                        <a href="${courseUrl}/${course.id}/edit"
                           class="text-[#A5683F] font-semibold hover:text-[#4A3025] transition">
                            Edit
                        </a>

                        <form
                            action="${courseUrl}/${course.id}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >

                            <input
                                type="hidden"
                                name="_token"
                                value="${csrfToken}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button type="submit"
                                    class="text-red-700 font-semibold hover:text-red-900 transition">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>
            `;
        }

        // Debounced search event
        searchInput.addEventListener('input', function() {

            // Cancel previous timer
            clearTimeout(searchTimeout);

            // Start a new timer
            searchTimeout = setTimeout(() => {

                searchCourses(searchInput.value);

            }, 500);

        });

    </script>

</x-layouts.app>
