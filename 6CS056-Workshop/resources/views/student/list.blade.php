<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Manage and search registered students.</p>
        </div>

        <a href="{{ route('students.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
            Create Student
        </a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-5 max-w-md">
            <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
                Search Students
            </label>
            <input
                type="search"
                id="student-search"
                placeholder="Search by name or email..."
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-results" class="divide-y divide-gray-200 text-gray-700">
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="student-pagination"
            aria-label="Student pagination"
            class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 pt-4">

            <button type="button" id="previous-page" disabled
                class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition enabled:hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                Previous
            </button>

            <span id="page-status" class="text-sm font-medium text-gray-600">
                Page 1
            </span>

            <button type="button" id="next-page" disabled
                class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition enabled:hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                Next
            </button>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#student-search');
        const studentResults = document.querySelector('#student-results');
        const previousPage = document.querySelector('#previous-page');
        const nextPage = document.querySelector('#next-page');
        const pageStatus = document.querySelector('#page-status');
        const searchUrl = "{{ route('students.data') }}";

        let currentPage = 1;
        let lastPage = 1;
        let searchTimeout;
        let studentController = null;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function loadStudents(search = searchInput.value, page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const params = new URLSearchParams({
                    search,
                    page: String(page),
                });

                const response = await fetch(`${searchUrl}?${params}`, {
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch students');
                }

                const data = await response.json();
                currentPage = data.current_page;
                lastPage = data.last_page;

                if (data.students.length === 0) {
                    studentResults.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                        </tr>
                    `;
                } else {
                    studentResults.innerHTML = data.students
                        .map(buildTableRow)
                        .join('');
                }

                previousPage.disabled = currentPage <= 1;
                nextPage.disabled = currentPage >= lastPage;
                pageStatus.textContent = `Page ${currentPage} of ${lastPage}`;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student search error:', error);
                studentResults.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">Unable to load students.</td>
                    </tr>
                `;
            }
        }

        function buildTableRow(student) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            return `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">${escapeHtml(student.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="/students/${student.id}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/students/${student.id}/edit" class="font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                            <form action="/students/${student.id}"
                                method="POST"
                                class="inline-flex"
                                onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                    class="rounded-md bg-red-600 px-3 py-2 text-xs font-medium text-white hover:bg-red-700 transition cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadStudents(this.value, 1);
            }, 400);
        });

        previousPage.addEventListener('click', () => {
            if (currentPage > 1) {
                loadStudents(searchInput.value, currentPage - 1);
            }
        });

        nextPage.addEventListener('click', () => {
            if (currentPage < lastPage) {
                loadStudents(searchInput.value, currentPage + 1);
            }
        });

        loadStudents('', 1);
    </script>
</x-layouts.app>