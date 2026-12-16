
<x-layouts.app title="Students">

    {{-- Page heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-[#4A3025]">
                Students
            </h1>


        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center bg-[#F4B183] text-[#4A3025] px-5 py-3 rounded-lg font-semibold hover:bg-[#E8A16F] transition shadow-sm">
            + Create Student
        </a>

    </div>

    
    {{-- Student Search --}}
    <div
        style="background: #FFFFFF; padding: 24px; margin-bottom: 32px; border: 1px solid #E8DFD0; border-radius: 14px; box-shadow: 0 2px 8px rgba(74, 48, 37, 0.05); box-sizing: border-box; width: 100%;"
    >

        <label
            for="student-search"
            style="display: block; margin-bottom: 12px; font-size: 15px; font-weight: 600; color: #4A3025;"
        >
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
            data-search-url="{{ route('students.data') }}"
            data-student-url="{{ url('/students') }}"
            data-csrf-token="{{ csrf_token() }}"
            style="display: block; width: 100%; height: 48px; box-sizing: border-box; padding: 0 15px; border: 1px solid #D8C9B8; border-radius: 9px; background: #FDFBF7; color: #4A3025; font-size: 15px; outline: none;"
        >

    </div>


    {{-- Student Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-[#E8DFD0] overflow-x-auto">

        <table class="w-full text-left border-collapse">

            <thead class="bg-[#4A3025] text-[#F8F1E3]">

                <tr>
                    <th class="px-5 py-4 font-semibold">ID</th>
                    <th class="px-5 py-4 font-semibold">Name</th>
                    <th class="px-5 py-4 font-semibold">Email</th>
                    <th class="px-5 py-4 font-semibold">Phone</th>
                    <th class="px-5 py-4 font-semibold">Actions</th>
                </tr>

            </thead>

            <tbody id="student-table-body" class="divide-y divide-[#E8DFD0]">

                <tr>
                    <td colspan="5" class="px-5 py-6 text-center text-[#78845A]">
                        Loading students...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    
    {{-- Pagination Controls --}}
    <div class="w-full flex flex-col sm:flex-row items-center justify-between gap-4 mt-6 mb-8">

        <button
            type="button"
            id="student-previous"
            style="background-color: #78845A; color: white; padding: 10px 22px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; min-width: 110px;"
            disabled
        >
            Previous
        </button>

        <span
            id="student-page"
            class="text-sm font-semibold text-[#4A3025]"
        >
            Page 1 of 1
        </span>

        <button
            type="button"
            id="student-next"
            style="background-color: #78845A; color: white; padding: 10px 22px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; min-width: 110px;"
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
                        <td colspan="5" class="px-5 py-6 text-center text-red-700">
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
                        <td colspan="5" class="px-5 py-6 text-center text-[#78845A]">
                            No students found.
                        </td>
                    </tr>
                `;

                return;
            }

            studentTableBody.innerHTML = students.map(student => `
                <tr class="hover:bg-[#F8F1E3] transition">

                    <td class="px-5 py-4 text-[#4A3025]">
                        ${escapeHTML(student.id)}
                    </td>

                    <td class="px-5 py-4 font-semibold text-[#4A3025]">
                        ${escapeHTML(student.name)}
                    </td>

                    <td class="px-5 py-4 text-[#6B6259]">
                        ${escapeHTML(student.email)}
                    </td>

                    <td class="px-5 py-4 text-[#6B6259]">
                        ${escapeHTML(student.phone)}
                    </td>

                    <td class="px-5 py-4">

                        <div class="flex flex-wrap items-center gap-3">

                            <a href="${studentUrl}/${student.id}"
                               class="text-[#78845A] font-semibold hover:text-[#4A3025] transition">
                                View
                            </a>

                            <a href="${studentUrl}/${student.id}/edit"
                               class="text-[#A5683F] font-semibold hover:text-[#4A3025] transition">
                                Edit
                            </a>

                            <form
                                action="${studentUrl}/${student.id}"
                                method="POST"
                                class="inline"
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

                                <button type="submit"
                                        class="text-red-700 font-semibold hover:text-red-900 transition">
                                    Delete
                                </button>

                            </form>

                        </div>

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
