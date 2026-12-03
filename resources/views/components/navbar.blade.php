
<nav class="navbar">

    <a href="{{ url('/') }}" class="brand">
        Training Institute
    </a>

    <div>

        {{-- Show these links when user is logged out --}}
        @guest

            <a href="{{ route('register') }}">
                Register
            </a>

            <a href="{{ route('login') }}">
                Login
            </a>

        @endguest


        {{-- Show these links when user is logged in --}}
        @auth

            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>

            {{-- Logout form --}}
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf

                <button type="submit">
                    Log Out
                </button>
            </form>

        @endauth

    </div>

</nav>
