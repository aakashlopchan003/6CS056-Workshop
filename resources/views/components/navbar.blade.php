<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>

    <div>
        @guest
            <a href="{{ url('/register') }}"
               class="{{ request()->is('register') ? 'active' : '' }}">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="{{ request()->routeIs('login') ? 'active' : '' }}">
                Login
            </a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>

            <form method="POST" action="{{ url('/logout') }}" style="display:inline">
                @csrf
                <button type="submit"
                        style="background:none;border:none;color:inherit;font:inherit;cursor:pointer;padding:0;">
                    Log Out
                </button>
            </form>
        @endauth
    </div>
</nav>