<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-tight text-white">Training Institute</a>

        <div class="flex flex-wrap items-center gap-1">
            @guest
                <a href="{{ url('/register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium {{ request()->is('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Students
                </a>

                <form method="POST" action="{{ url('/logout') }}" class="m-0">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>