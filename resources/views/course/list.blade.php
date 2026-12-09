
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create New Course
    </a>

    {{-- Course Search --}}
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            data-search-url="{{ route('courses.search') }}"
            data-course-url="{{ url('/courses') }}"
            data-csrf-token="{{ csrf_token() }}"
        >
    </div>

    <br><br>

    {{-- Course Results --}}
    <div id="course-results">

        @forelse($courses as $course)

            <div>
                <h2>{{ $course->name }}</h2>

                <p>Description: {{ $course->description }}</p>
                <p>Duration: {{ $course->duration }} weeks</p>
                <p>Fee: {{ $course->fee }}</p>
                <p>Difficulty: {{ $course->difficulty }}</p>
                <p>Active: {{ $course->is_active ? 'Yes' : 'No' }}</p>

                <a href="{{ route('courses.show', $course) }}">
                    View
                </a>

                <a href="{{ route('courses.edit', $course) }}">
                    Edit
                </a>

                <x-delete-form
                    :action="route('courses.destroy', $course)"
                />

                <hr>
            </div>

        @empty

            <p>No courses found.</p>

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
                        '<p>No courses found.</p>';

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
                    '<p>Something went wrong while searching courses.</p>';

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
                <div>
                    <h2>${escapeHTML(course.name)}</h2>

                    <p>Description: ${escapeHTML(course.description)}</p>
                    <p>Duration: ${escapeHTML(course.duration)} weeks</p>
                    <p>Fee: ${Number(course.fee).toFixed(2)}</p>
                    <p>Difficulty: ${escapeHTML(course.difficulty)}</p>
                    <p>Active: ${course.is_active ? 'Yes' : 'No'}</p>

                    <a href="${courseUrl}/${course.id}">
                        View
                    </a>

                    <a href="${courseUrl}/${course.id}/edit">
                        Edit
                    </a>

                    <form
                        action="${courseUrl}/${course.id}"
                        method="POST"
                        class="inline-form"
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

                        <button type="submit" class="btn">
                            Delete
                        </button>
                    </form>

                    <hr>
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
