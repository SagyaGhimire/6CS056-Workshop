
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <br><br>

    {{-- Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
            data-search-url="{{ route('students.data') }}"
            data-student-url="{{ url('/students') }}"
            data-csrf-token="{{ csrf_token() }}"
        >
    </div>

    <br>

    {{-- Student Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
        </tbody>
    </table>

    <br>

    {{-- Pagination Controls --}}
    <div class="pagination">

        <button
            type="button"
            id="student-previous"
            class="btn"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1 of 1
        </span>

        <button
            type="button"
            id="student-next"
            class="btn"
            disabled
        >
            Next
        </button>

    </div>

    {{-- Student JavaScript --}}
    <script>

        // Get HTML elements
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentPrevious = document.querySelector('#student-previous');
        const studentNext = document.querySelector('#student-next');
        const studentPage = document.querySelector('#student-page');

        // Get Laravel values from HTML data attributes
        const studentDataUrl = studentSearch.dataset.searchUrl;
        const studentUrl = studentSearch.dataset.studentUrl;
        const csrfToken = studentSearch.dataset.csrfToken;

        // Store current and last page
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // Store current Fetch request controller
        let studentController = null;

        // Store search timer
        let studentSearchTimeout;

        // Load students from Laravel
        async function loadStudents(page = 1) {

            const search = studentSearch.value;

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            // Create new request controller
            studentController = new AbortController();

            const controller = studentController;

            // Prepare URL parameters
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `${studentDataUrl}?${params.toString()}`;

            try {

                // Send Fetch request
                const response = await fetch(url, {
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                // Display student records
                renderStudents(data.students);

                // Update page information
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">
                            Something went wrong while loading students.
                        </td>
                    </tr>
                `;
            }
        }

        // Display students inside the table
        function renderStudents(students) {

            if (students.length === 0) {

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                return;
            }

            studentTableBody.innerHTML = students.map(student => `
                <tr>
                    <td>${escapeHTML(student.id)}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>

                    <td>
                        <a href="${studentUrl}/${student.id}">
                            View
                        </a>

                        <a href="${studentUrl}/${student.id}/edit">
                            Edit
                        </a>

                        <form
                            action="${studentUrl}/${student.id}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this student?')"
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

                            <button type="submit">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        // Escape HTML characters
        function escapeHTML(value) {

            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);

        }

        // Update pagination controls
        function updateStudentPagination(currentPage, lastPage) {

            studentPage.textContent =
                `Page ${currentPage} of ${lastPage}`;

            studentPrevious.disabled = currentPage <= 1;

            studentNext.disabled = currentPage >= lastPage;

        }

        // Load first page when the page opens
        document.addEventListener('DOMContentLoaded', function() {

            loadStudents(1);

        });

        // Next button functionality
        studentNext.addEventListener('click', function() {

            if (currentStudentPage < lastStudentPage) {

                loadStudents(currentStudentPage + 1);

            }

        });

        // Previous button functionality
        studentPrevious.addEventListener('click', function() {

            if (currentStudentPage > 1) {

                loadStudents(currentStudentPage - 1);

            }

        });

        // Debounced student search
        studentSearch.addEventListener('input', function() {

            // Cancel previous timer
            clearTimeout(studentSearchTimeout);

            // Wait 500 milliseconds before searching
            studentSearchTimeout = setTimeout(function() {

                // Start searching from page 1
                loadStudents(1);

            }, 500);

        });

    </script>

</x-layouts.app>
