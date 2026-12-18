<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Training Institute</title>

    <link rel="stylesheet"
          href="{{ asset('css/auth.css') }}">
</head>

<body>

    <!-- Logout Success Message -->
    @if(session('success'))
        <div class="success-message" role="status">
            {{ session('success') }}
        </div>
    @endif


    <!-- Login Card -->
    <div class="auth-container">

        <h1>Welcome Back</h1>

        <p class="auth-subtitle">
            Login to access your account
        </p>


        <!-- Validation Errors -->
        @if($errors->any())
            <ul class="error-list" role="alert">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>
        @endif


        <!-- Login Form -->
        <form method="POST"
              action="{{ route('login') }}">

            @csrf

            <!-- Email -->
            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    autocomplete="email"
                    required
                >

            </div>


            <!-- Password -->
            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

            </div>


            <!-- Login Button -->
            <button type="submit"
                    class="auth-button">
                Login
            </button>

        </form>


        <!-- Registration Link -->
        <p class="auth-footer">

            Don't have an account?

            <a href="{{ route('register') }}">
                Create Account
            </a>

        </p>

    </div>

</body>
</html>