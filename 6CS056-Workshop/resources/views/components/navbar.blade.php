<nav class="bg-gray-900 text-white px-4 py-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <a href="{{ url('/') }}" class="text-xl font-bold tracking-wide">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">

            @auth
            <a
                href="{{ route('students.index') }}"
                class="px-4 py-2 rounded-md hover:bg-gray-700 transition {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                Students
            </a>

            <a
                href="{{ route('courses.index') }}"
                class="px-4 py-2 rounded-md hover:bg-gray-700 transition {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                Courses
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="px-4 py-2 rounded-md hover:bg-red-600 transition cursor-pointer">
                    Log Out
                </button>
            </form>
            @endauth

            @guest
            <a href="{{ route('register') }}" class="px-4 py-2 rounded-md hover:bg-gray-700 transition">
                Register
            </a>

            <a href="{{ route('login') }}" class="px-4 py-2 rounded-md hover:bg-gray-700 transition">
                Login
            </a>
            @endguest

        </div>
    </div>
</nav>