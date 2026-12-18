<style>
    .site-navbar {
        background: #1e293b;
        padding: 16px;
        margin-bottom: 30px;
    }

    .navbar-container {
        max-width: 1200px;
        margin: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .navbar-brand {
        color: white;
        text-decoration: none;
        font-size: 24px;
        font-weight: bold;
    }

    .navbar-links {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .navbar-links a {
        color: white;
        text-decoration: none;
    }

    .navbar-links a:hover {
        color: #93c5fd;
    }

    .logout-button {
        background: #ef4444;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    .logout-button:hover {
        background: #dc2626;
    }

    /* Mobile screens */
    @media (max-width: 640px) {

        .navbar-container {
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .navbar-brand {
            font-size: 22px;
            text-align: center;
        }

        .navbar-links {
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            width: 100%;
        }

        .navbar-links a {
            font-size: 14px;
        }

        .logout-button {
            padding: 8px 14px;
            font-size: 14px;
        }
    }
</style>

<nav class="site-navbar">

    <div class="navbar-container">

        <a
            href="{{ route('students.index') }}"
            class="navbar-brand"
        >
            Training Institute
        </a>

        <div class="navbar-links">

            @auth

                <a href="{{ route('students.index') }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}">
                    Courses
                </a>

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="logout-button"
                    >
                        Logout
                    </button>

                </form>

            @endauth

            @guest

                <a href="{{ route('login') }}">
                    Login
                </a>

                <a href="{{ route('register') }}">
                    Register
                </a>

            @endguest

        </div>

    </div>

</nav>