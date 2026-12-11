<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name or email...">
    </div>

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

        <tbody id="student-results">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div id="student-pagination" aria-label="Student pagination">
        <button type="button" id="previous-page" class="btn" disabled>Previous</button>
        <span id="page-status">Page 1</span>
        <button type="button" id="next-page" class="btn" disabled>Next</button>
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
                            <td colspan="5">No students found.</td>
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
                        <td colspan="5">Unable to load students.</td>
                    </tr>
                `;
            }
        }

        function buildTableRow(student) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            return `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}"
                            method="POST"
                            class="inlineform"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {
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