<x-layouts.app title="Course Details">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
        <p class="mt-1 text-sm text-gray-500">View information about this course.</p>
    </div>

    <div class="max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-1 whitespace-pre-line text-gray-900">{{ $course->description ?: 'No description provided.' }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="mt-1 text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="mt-1 text-gray-900">Rs. {{ number_format($course->fee, 2) }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="mt-1 text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Active Status</p>
                @if($course->is_active)
                <span class="mt-1 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">Active</span>
                @else
                <span class="mt-1 inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">Inactive</span>
                @endif
            </div>

        </div>

        <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5">
            <a href="{{ route('courses.edit', $course) }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
                class="inline-flex items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 transition">
                Back to Courses
            </a>
        </div>
    </div>
</x-layouts.app>