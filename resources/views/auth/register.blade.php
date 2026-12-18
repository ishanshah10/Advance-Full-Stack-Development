<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create Account | Training Institute</title>

    <link rel="stylesheet"
          href="{{ asset('css/auth.css') }}">
</head>

<body>

    <!-- Registration Card -->
    <div class="auth-container">

        <h1>Create Account</h1>

        <p class="auth-subtitle">
            Register to access your account
        </p>


        <!-- Validation Errors -->
        @if($errors->any())

            <ul class="error-list" role="alert">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        @endif


        <!-- Registration Form -->
        <form method="POST"
              action="{{ route('register') }}">

            @csrf


            <!-- Name -->
            <div class="form-group">

                <label for="name">
                    Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your name"
                    autocomplete="name"
                    required
                >

            </div>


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
                    placeholder="Create a password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

            </div>


            <!-- Confirm Password -->
            <div class="form-group">

                <label for="password_confirmation">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

            </div>


            <!-- Submit Button -->
            <button
                type="submit"
                class="auth-button"
            >
                Create Account
            </button>

        </form>


        <!-- Login Link -->
        <p class="auth-footer">

            Already have an account?

            <a href="{{ route('login') }}">
                Login
            </a>

        </p>

    </div>

</body>
</html>