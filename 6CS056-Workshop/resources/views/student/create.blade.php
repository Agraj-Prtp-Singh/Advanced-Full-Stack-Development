<x-layouts.app title="Create Student">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST"
        class="max-w-2xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

        @csrf

        <x-students.form :student="new \App\Models\Student()" />

        <div class="mt-6 flex items-center gap-3">
            <button type="submit"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer">
                Create Student
            </button>

            <a href="{{ route('students.index') }}"
                class="inline-flex items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</x-layouts.app>