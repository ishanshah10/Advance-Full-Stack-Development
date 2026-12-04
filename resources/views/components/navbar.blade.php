
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">

        <a class="navbar-brand" href="{{ route('students.index') }}">
            Training Institute
        </a>

        <div class="navbar-nav ms-auto">

            @auth
                <a href="{{ route('students.index') }}"
                   class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Courses
                </a>

                <form method="POST" action="{{ route('logout') }}" class="d-flex">
                    @csrf
                    <button type="submit" class="nav-link border-0 bg-transparent">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="nav-link">
                    Login
                </a>

                <a href="{{ route('register') }}" class="nav-link">
                    Register
                </a>
            @endguest

        </div>
    </div>
</nav>
