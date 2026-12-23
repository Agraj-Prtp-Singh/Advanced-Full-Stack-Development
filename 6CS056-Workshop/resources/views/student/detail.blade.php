<x-layouts.app title="Student Details">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
        <p class="mt-1 text-sm text-gray-500">View information about this student.</p>
    </div>

    <div class="max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 text-gray-900">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Email</p>
                <p class="mt-1 break-all text-gray-900">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Phone</p>
                <p class="mt-1 text-gray-900">{{ $student->phone ?: 'Not provided' }}</p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="mt-1 whitespace-pre-line text-gray-900">{{ $student->address ?: 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="mt-1 text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Age</p>
                <p class="mt-1 text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

        </div>

        <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5">
            <a href="{{ route('students.edit', $student) }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
                class="inline-flex items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 transition">
                Back to Students
            </a>
        </div>
    </div>
</x-layouts.app>