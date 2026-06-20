<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anis — Sign Up</title>
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
</head>
<body>

    <div class="container">

        <div class="image-section"></div>

        <div class="login-section">
            <div class="brand-header">
                <div class="brand-logo">ANIS</div>
                <div class="brand-tagline">Helping stray animals find their forever home</div>
            </div>

            <form class="login-form" method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                <h2 class="form-title">Create Account</h2>

                <div class="input-group">
                    <label for="username">Full Name</label>
                    <div class="input-container">
                        <i class="fas fa-user icon"></i>
                        <input id="username" type="text" name="name"
                            value="{{ old('name') }}" required autocomplete="name"
                            placeholder="Your full name"
                            class="@error('name') is-invalid @enderror">
                    </div>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="email">Email Address</label>
                    <div class="input-container">
                        <i class="fas fa-envelope icon"></i>
                        <input id="email" type="email" name="email"
                            value="{{ old('email') }}" required autocomplete="email"
                            placeholder="you@example.com"
                            class="@error('email') is-invalid @enderror">
                    </div>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="phone">Phone Number</label>
                    <div class="input-container">
                        <i class="fas fa-phone icon"></i>
                        <input id="phone" type="text" name="phone"
                            value="{{ old('phone') }}" required autocomplete="tel"
                            placeholder="e.g. 01012345678"
                            class="@error('phone') is-invalid @enderror">
                    </div>
                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="passwordField">Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock icon"></i>
                        <input id="passwordField" type="password" name="password"
                            required autocomplete="new-password"
                            placeholder="At least 8 characters"
                            class="@error('password') is-invalid @enderror">
                        <i class="fas fa-eye-slash toggle-password" id="togglePassword"
                            onclick="togglePass('passwordField','togglePassword')"></i>
                    </div>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="confirmPasswordField">Confirm Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock icon"></i>
                        <input id="confirmPasswordField" type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="Repeat your password">
                        <i class="fas fa-eye-slash toggle-password" id="toggleConfirmPassword"
                            onclick="togglePass('confirmPasswordField','toggleConfirmPassword')"></i>
                    </div>
                </div>

                <div class="terms-shelter-row">
                    <label class="terms-checkbox">
                        <input type="checkbox" id="accept_terms" required>
                        I accept the
                        <a class="terms-link" onclick="openTerms(event)">Terms & Conditions</a>
                    </label>
                    <a href="{{ route('shelter.register') }}" class="shelter-link">
                        <i class="fas fa-building"></i>
                        Shelter? Sign up
                    </a>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-user-plus" style="margin-right:8px;"></i>
                    Create Account
                </button>

                <div class="divider">
                    <hr class="line"><span class="or-text">or sign up with</span><hr class="line">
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
                    Already have an account?
                    <a href="{{ route('login') }}" class="signup-link">Login</a>
                </p>
            </form>
        </div>
    </div>

    {{-- ── Terms & Conditions Modal ── --}}
    <div class="modal-overlay" id="termsModal">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Terms & Conditions</h2>
                <button class="modal-close" onclick="closeTerms()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <h3>1. Introduction</h3>
                <p>Welcome to <strong>ANIS</strong> — Animal Information & Support Platform. By creating an account and using our services, you agree to these Terms & Conditions. Please read them carefully before proceeding.</p>

                <h3>2. Purpose of the Platform</h3>
                <p>ANIS is a platform dedicated to helping stray, lost, and found animals. Our mission is to connect animal lovers, shelters, and communities to improve the lives of animals in need. The platform allows users to:</p>
                <ul>
                    <li>Report lost, found, or stray animals</li>
                    <li>Browse and request adoption of shelter animals</li>
                    <li>Register and manage their personal pets</li>
                    <li>Use AI-powered tools to match lost pets with reports</li>
                </ul>

                <h3>3. User Responsibilities</h3>
                <p>As a registered user of ANIS, you agree to:</p>
                <ul>
                    <li>Provide accurate and truthful information when registering and posting</li>
                    <li>Only post content related to real animals and real situations</li>
                    <li>Treat all animals, users, and shelters with respect and care</li>
                    <li>Not use the platform for any commercial, fraudulent, or harmful purposes</li>
                    <li>Not post misleading, false, or offensive content</li>
                </ul>

                <h3>4. Animal Welfare</h3>
                <p>ANIS is committed to animal welfare. Any reports of animal abuse, neglect, or exploitation discovered through the platform will be reported to the relevant authorities. Users found to be misusing the platform in ways that harm animals will be permanently banned.</p>

                <h3>5. Privacy & Data</h3>
                <p>We collect and store your personal information (name, email, profile photo) solely to provide our services. Your data will never be sold to third parties. By using Google or Facebook login, you authorize us to access your basic profile information from those services.</p>

                <h3>6. Content & Images</h3>
                <p>By uploading images to ANIS, you confirm that you own the rights to those images or have permission to use them. Uploaded images may be used by our AI system for pet matching purposes only.</p>

                <h3>7. Account Termination</h3>
                <p>ANIS administrators reserve the right to suspend or permanently ban any account that violates these Terms & Conditions, without prior notice.</p>

                <h3>8. Disclaimer</h3>
                <p>ANIS connects users and shelters but is not responsible for the outcome of adoptions or animal care decisions. Always verify shelter information before completing an adoption.</p>

                <h3>9. Changes to Terms</h3>
                <p>We reserve the right to update these Terms & Conditions at any time. Continued use of the platform after changes constitutes acceptance of the new terms.</p>
            </div>
            <div class="modal-footer">
                <button class="btn-decline" onclick="declineTerms()">Decline</button>
                <button class="btn-accept" onclick="acceptTerms()">
                    <i class="fas fa-check" style="margin-right:6px;"></i>
                    I Accept
                </button>
            </div>
        </div>
    </div>

    <script>
        function togglePass(fieldId, iconId) {
            const f = document.getElementById(fieldId);
            const i = document.getElementById(iconId);
            if (f.type === 'password') {
                f.type = 'text';
                i.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                f.type = 'password';
                i.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }

        function openTerms(e) {
            e.preventDefault();
            document.getElementById('termsModal').classList.add('active');
        }

        function closeTerms() {
            document.getElementById('termsModal').classList.remove('active');
        }

        function acceptTerms() {
            document.getElementById('accept_terms').checked = true;
            closeTerms();
        }

        function declineTerms() {
            document.getElementById('accept_terms').checked = false;
            closeTerms();
        }

        document.getElementById('termsModal').addEventListener('click', function(e) {
            if (e.target === this) closeTerms();
        });
    </script>

</body>
</html>