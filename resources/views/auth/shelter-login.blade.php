<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anis — Shelter Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
</head>
<body>

    <div class="container">

        <div class="login-section">
            <div class="brand-header">
                <div class="brand-logo">ANIS</div>
                <div class="brand-tagline">Shelter Management Portal</div>
            </div>

            <form class="login-form" method="POST" action="{{ route('shelter.login') }}">
                @csrf

                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                <h2 class="form-title">Shelter Login</h2>

                <div class="input-group">
                    <label for="email">Shelter Email</label>
                    <div class="input-container">
                        <i class="fas fa-building icon"></i>
                        <input type="email" id="email" name="email"
                            value="{{ old('email') }}" required autocomplete="email"
                            placeholder="shelter@example.com"
                            class="@error('email') is-invalid @enderror">
                    </div>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="passwordField">Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock icon"></i>
                        <input id="passwordField" type="password" name="password"
                            required autocomplete="current-password"
                            placeholder="Your password"
                            class="@error('password') is-invalid @enderror">
                        <i class="fas fa-eye-slash toggle-password" id="togglePassword"
                            onclick="togglePass()"></i>
                    </div>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="login-btn" style="margin-top:16px;">
                    <i class="fas fa-sign-in-alt" style="margin-right:8px;"></i>
                    Login as Shelter
                </button>

                <p class="signup-text" style="margin-top:20px;">
                    Don't have a shelter account?
                    <a href="{{ route('shelter.register') }}" class="signup-link">Register here</a>
                </p>

                <p class="signup-text" style="margin-top:8px;">
                    Are you a user?
                    <a href="{{ route('login') }}" class="signup-link">User Login</a>
                </p>
            </form>
        </div>

        <div class="image-section"></div>
    </div>

    <script>
        function togglePass() {
            const f = document.getElementById('passwordField');
            const i = document.getElementById('togglePassword');
            if (f.type === 'password') {
                f.type = 'text';
                i.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                f.type = 'password';
                i.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }
    </script>

</body>
</html>