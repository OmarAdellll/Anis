<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anis — Register Shelter</title>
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
                <div class="brand-tagline">Register your shelter & help animals find homes</div>
            </div>

            <form class="login-form" method="POST" action="{{ route('shelter.register') }}">
                @csrf

                <h2 class="form-title">Register Your Shelter</h2>

                <div class="input-group">
                    <label for="name">Shelter Name</label>
                    <div class="input-container">
                        <i class="fas fa-building icon"></i>
                        <input id="name" type="text" name="name"
                            value="{{ old('name') }}" required
                            placeholder="Your shelter's official name"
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
                            placeholder="shelter@example.com"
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
                            value="{{ old('phone') }}" required
                            placeholder="+1 234 567 890"
                            class="@error('phone') is-invalid @enderror">
                    </div>
                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="city">City</label>
                    <div class="input-container">
                        <i class="fas fa-city icon"></i>
                        <input id="city" type="text" name="city"
                            value="{{ old('city') }}" required
                            placeholder="Your city"
                            class="@error('city') is-invalid @enderror">
                    </div>
                    @error('city')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="address">Full Address</label>
                    <div class="input-container">
                        <i class="fas fa-map-marker-alt icon"></i>
                        <input id="address" type="text" name="address"
                            value="{{ old('address') }}" required
                            placeholder="Street, building, area"
                            class="@error('address') is-invalid @enderror">
                    </div>
                    @error('address')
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
                    <a href="{{ route('login') }}" class="shelter-link">
                        <i class="fas fa-user"></i>
                        User? Login
                    </a>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-building" style="margin-right:8px;"></i>
                    Register Shelter
                </button>

                <p class="signup-text" style="margin-top:16px;">
                    Already have a shelter account?
                    <a href="{{ route('shelter.login') }}" class="signup-link">Login here</a>
                </p>
            </form>
        </div>
    </div>

    {{-- ── Terms & Conditions Modal ── --}}
    <div class="modal-overlay" id="termsModal">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Shelter Terms & Conditions</h2>
                <button class="modal-close" onclick="closeTerms()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <h3>1. Shelter Registration & Approval</h3>
                <p>All shelter registrations are subject to review and approval by ANIS administrators. Your shelter account will remain in <strong>pending</strong> status until approved. You will not be able to login or list animals until your application is approved.</p>

                <h3>2. Shelter Eligibility</h3>
                <p>To register as a shelter on ANIS, your organization must:</p>
                <ul>
                    <li>Be a legitimate animal shelter or rescue organization</li>
                    <li>Have a physical address and verifiable contact information</li>
                    <li>Be committed to the ethical treatment and welfare of animals</li>
                    <li>Comply with all local laws and regulations regarding animal care</li>
                </ul>

                <h3>3. Shelter Responsibilities</h3>
                <p>As an approved shelter on ANIS, you agree to:</p>
                <ul>
                    <li>Provide accurate and up-to-date information about animals listed for adoption</li>
                    <li>Respond to adoption requests in a timely manner</li>
                    <li>Only list animals that are genuinely available for adoption</li>
                    <li>Conduct proper screening of potential adopters</li>
                    <li>Update the status of animals promptly (adopted, unavailable, etc.)</li>
                </ul>

                <h3>4. Animal Welfare Standards</h3>
                <p>All animals listed on ANIS must be properly cared for, vaccinated (where applicable), and treated humanely. ANIS reserves the right to remove any shelter found to be mistreating animals or providing false information.</p>

                <h3>5. Adoption Process</h3>
                <p>ANIS facilitates the connection between adopters and shelters but is not responsible for the final adoption decision. Shelters are solely responsible for conducting appropriate background checks and home visits before approving adoptions.</p>

                <h3>6. Content & Images</h3>
                <p>All images and information uploaded by shelters must be accurate and represent real animals currently in your care. Misleading content will result in immediate account suspension.</p>

                <h3>7. Account Management</h3>
                <p>Shelter accounts that remain inactive for more than 6 months, or that violate these terms, may be suspended or permanently removed at the discretion of ANIS administrators.</p>

                <h3>8. Data & Privacy</h3>
                <p>Shelter information (name, address, contact details) will be visible to users browsing for adoption. By registering, you consent to this information being displayed on the platform.</p>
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