
<nav class="bg-[#4A3025] text-[#F8F1E3] shadow-md">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-3">

        {{-- Website brand --}}
        <a href="{{ url('/') }}"
           class="text-lg sm:text-xl font-bold text-[#F4B183] hover:text-[#F8F1E3] transition">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-3 sm:gap-6">

            @guest

                <a href="{{ route('register') }}"
                   class="text-sm sm:text-base hover:text-[#F4B183] transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="text-sm sm:text-base hover:text-[#F4B183] transition">
                    Login
                </a>

            @endguest

            @auth

                <a href="{{ route('students.index') }}"
                   class="text-sm sm:text-base hover:text-[#F4B183] transition {{ request()->routeIs('students.*') ? 'text-[#F4B183] font-bold' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="text-sm sm:text-base hover:text-[#F4B183] transition {{ request()->routeIs('courses.*') ? 'text-[#F4B183] font-bold' : '' }}">
                    Courses
                </a>

                {{-- Logout form --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="bg-[#F4B183] text-[#4A3025] px-3 sm:px-4 py-2 rounded-lg text-sm font-semibold hover:bg-[#E8A16F] transition">
                        Log Out
                    </button>
                </form>

            @endauth

        </div>

    </div>

</nav>
