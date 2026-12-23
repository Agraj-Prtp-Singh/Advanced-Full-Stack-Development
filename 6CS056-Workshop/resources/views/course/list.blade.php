<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage and search available courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
            Create Course
        </a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-5 max-w-md">
            <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
                    @forelse($courses as $course)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->duration }} weeks</td>
                        <td class="px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">
                            @if($course->is_active)
                            <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Yes</span>
                            @else
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('courses.show', $course) }}"
                                    class="font-medium text-blue-600 hover:text-blue-800">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                    class="font-medium text-indigo-600 hover:text-indigo-800">
                                    Edit
                                </a>

                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        const searchUrl = "{{ route('courses.search') }}";

        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            try {
                const params = new URLSearchParams({
                    search: search
                });

                const response = await fetch(`${searchUrl}?${params}`, {
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch courses');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">
                            Unable to load courses.
                        </td>
                    </tr>
                `;
            }
        }

        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 400);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            return `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">
                        ${course.is_active
                            ? '<span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Yes</span>'
                            : '<span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>'}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="/courses/${course.id}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/courses/${course.id}/edit" class="font-medium text-indigo-600 hover:text-indigo-800">Edit</a>

                            <form action="/courses/${course.id}"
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
    </script>
</x-layouts.app>