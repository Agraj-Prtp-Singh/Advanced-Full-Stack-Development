<x-layouts.app>
    <div class="max-w-md mx-auto mt-10">

        <h1 class="text-2xl font-bold mb-6">
            Register
        </h1>

        <form action="{{ route('register') }}" method="POST">

            @csrf

            <div class="mb-4">
                <label>Name</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full border rounded p-2">

                @error('name')
                <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full border rounded p-2">

                @error('email')
                <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border rounded p-2">

                @error('password')
                <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label>Confirm Password</label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="w-full border rounded p-2">
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Register
            </button>

        </form>

        <p class="mt-4">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600">
                Login
            </a>
        </p>

    </div>
</x-layouts.app>