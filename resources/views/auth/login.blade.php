<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anis — Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
</head>
<body>

    <div class="container">

        <div class="login-section">
            <div class="brand-header">
                <div class="brand-logo">ANIS</div>
                <div class="brand-tagline">Helping stray animals find their forever home</div>
            </div>

            <form class="login-form" method="POST" action="{{ route('login') }}">
                @csrf

                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                <h2 class="form-title">Welcome Back</h2>

                <div class="input-group">
                    <label for="email">Email Address</label>
                    <div class="input-container">
                        <i class="fas fa-envelope icon"></i>
                        <input type="email" id="email" name="email"
                            value="{{ old('email') }}" required autocomplete="email"
                            placeholder="you@example.com"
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

                <div class="options-row">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }}>
                        Remember Me
                    </label>
                    @if (Route::has('password.request'))
                        <a class="forgot-password" href="{{ route('password.request') }}">
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt" style="margin-right:8px;"></i>
                    Login
                </button>

                <div class="divider">
                    <hr class="line"><span class="or-text">or continue with</span><hr class="line">
                </div>

                <div class="social-login">
                    <a href="{{ route('auth.google') }}" class="social-btn google-btn">
                        <i class="fab fa-google google-icon"></i>
                        Google
                    </a>
                    <a href="{{ route('auth.facebook') }}" class="social-btn facebook-btn">
                        <i class="fab fa-facebook-f facebook-icon"></i>
                        Facebook
                    </a>
                </div>

                <p class="signup-text">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="signup-link">Sign up</a>
                </p>

                <p class="signup-text" style="margin-top:8px;">
                    Are you a shelter?
                    <a href="{{ route('shelter.login') }}" class="signup-link">Shelter Login</a>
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