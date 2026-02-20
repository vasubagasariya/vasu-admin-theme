<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('vendor/vasu-theme/login.css') }}">
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="authentication">

        <!-- Logo -->
        <div class="authentication-logo text-center mb-2">
            <img src="{{ asset('vendor/vasu-theme/logo.png') }}" class consider="h-16 mx-auto">
        </div>

        <!-- Login Box -->
        <div class="authentication-content">

            <div class="authentication-header text-center mb-6">
                <h1 class="title">Welcome Back</h1>
                <p class="description">Sign in to your dashboard</p>
            </div>

            <form method="POST" action="" class="authentication-form" autocomplete="on">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <div class="form-flex-col">

                    <div>
                        <label style="color: #000;">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="username"
                            class="ms-input w-full @error('email') error-input @enderror" placeholder="Enter email">

                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label style="color: #000;">Password</label>
                        <input type="password" name="password" autocomplete="current-password"
                            class="ms-input w-full @error('password') error-input @enderror"
                            placeholder="Enter password">
                        @error('password')
                            <p class="error-text">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 mt-3 text-sm">
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>

                </div>

                <button class="ms-btn ms-btn-primary btn-lg w-full mt-5">
                    Login
                </button>
                <center>
                    <a href="{{ route('dashboard') }}" class="mt-2">Go to Dashboard</a>
                </center>

            </form>

        </div>
    </div>
</body>

</html>
