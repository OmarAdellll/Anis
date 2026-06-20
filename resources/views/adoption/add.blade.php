<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add a Pet for Adoption — Anis</title>
    <link rel="stylesheet" href="{{ asset('css/adoption.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>

    <nav>
        <a href="{{ route('home') }}" class="logo_name" style="text-decoration:none; color:inherit; cursor:pointer;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="nav_logo">
            <span>Anis</span>
        </a>
        <div>
            <ul>
                <li><a class="home_nav" href="{{ route('home') }}">Home</a></li>
                <li><a class="home_nav" href="{{ route('report') }}">Report</a></li>
                <li><a class="home_nav" href="{{ route('findpet') }}">Find My Pet</a></li>
                <li><a class="active-nav" href="{{ route('adopt') }}">Adoption center</a></li>
                <li><a href="{{ route('learn') }}">Learn more</a></li>
            </ul>
        </div>
        <div class="auth-buttons">
            @auth
                @include('partials.notification-bell')
                <a href="{{ route('profile') }}" class="profile-icon">
                    <i class="fas fa-user"></i>
                    <span class="profile-name">{{ Auth::user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin-left:15px; display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @elseif(Auth::guard('shelter')->check())
                @include('partials.notification-bell')
                <a href="{{ route('profile') }}" class="profile-icon">
                    <i class="fas fa-user"></i>
                    <span class="profile-name">{{ Auth::guard('shelter')->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin-left:15px; display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}"><button>Login</button></a>
                <a href="{{ route('register') }}"><button>Sign Up</button></a>
            @endauth
        </div>
    </nav>

    <div style="max-width:780px; margin:30px auto 50px; padding:0 20px;">

        <a href="{{ route('adopt') }}"
            style="display:inline-flex; align-items:center; gap:8px; color:#ed5528; text-decoration:none; font-weight:600; margin-bottom:20px;">
            <i class="fas fa-arrow-left"></i> Back to Adoption Center
        </a>

        <h1 style="color:#ed5528; margin-bottom:8px;">Add a Pet for Adoption</h1>
        <p style="color:#666; margin-bottom:25px;">
            Fill in the details below. Your listing will be reviewed by an admin before it appears publicly.
        </p>

        @if (session('success'))
            <div style="padding:12px 20px; background:#d4edda; color:#155724; border-radius:8px; margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="padding:12px 20px; background:#f8d7da; color:#721c24; border-radius:8px; margin-bottom:20px;">
                @foreach ($errors->all() as $error)
                    <p style="margin:0"> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('adopt.store') }}" method="POST" enctype="multipart/form-data"
            style="background:#fff5f2; border:1px solid #ffe8e2; border-radius:14px; padding:30px;">
            @csrf

            {{-- ── Animal Type ── --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Type of animal *</label>
                <p style="color:#888; font-size:0.85rem; margin-bottom:10px;">Choose the type of pet you're listing</p>
                <div class="add-radio-group" style="display:flex; gap:10px; flex-wrap:wrap;">
                    @foreach (['dog' => 'Dog', 'cat' => 'Cat', 'bird' => 'Bird', 'other' => 'Other'] as $val => $label)
                        <label style="cursor:pointer;">
                            <input type="radio" name="animal_type" value="{{ $val }}" required
                                {{ old('animal_type') === $val ? 'checked' : '' }} style="display:none;"
                                class="type-radio">
                            <span class="type-pill"
                                style="display:inline-block; padding:10px 20px; border:1px solid #ed5528; border-radius:8px; background:white; color:#ed5528; font-weight:600;">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- ── Pet Name ── --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Pet Name *</label>
                <input type="text" name="name" required maxlength="100" value="{{ old('name') }}"
                    placeholder="e.g. Bella"
                    style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px;">
            </div>

            {{-- ── Breed ── --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Breed</label>
                <input type="text" name="breed" maxlength="100" value="{{ old('breed') }}"
                    placeholder="e.g. Golden Retriever"
                    style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px;">
            </div>

            {{-- ── Gender ── --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Gender *</label>
                <div style="display:flex; gap:10px;">
                    <label style="cursor:pointer; flex:1;">
                        <input type="radio" name="gender" value="male" required
                            {{ old('gender') === 'male' ? 'checked' : '' }} style="display:none;" class="gender-radio">
                        <span class="gender-pill"
                            style="display:block; text-align:center; padding:12px; border:1px solid #ed5528; border-radius:8px; background:white; color:#ed5528; font-weight:600;">
                            Male
                        </span>
                    </label>
                    <label style="cursor:pointer; flex:1;">
                        <input type="radio" name="gender" value="female" required
                            {{ old('gender') === 'female' ? 'checked' : '' }} style="display:none;"
                            class="gender-radio">
                        <span class="gender-pill"
                            style="display:block; text-align:center; padding:12px; border:1px solid #ed5528; border-radius:8px; background:white; color:#ed5528; font-weight:600;">
                            Female
                        </span>
                    </label>
                </div>
            </div>

            {{-- ── Age ── --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Age (in months)</label>
                <input type="number" name="age_months" min="0" max="600"
                    value="{{ old('age_months') }}" placeholder="e.g. 6"
                    style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px;">
                <p style="color:#888; font-size:0.8rem; margin-top:4px;">
                    For a 2-year-old, enter 24. For a 6-month-old, enter 6.
                </p>
            </div>

            {{-- ── Description ── --}}
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Description & personality</label>
                <textarea name="description" rows="5" maxlength="2000"
                    placeholder="Tell adopters about this pet — temperament, habits, what they're looking for in a home..."
                    style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px; font-family:inherit; resize:vertical;">{{ old('description') }}</textarea>
            </div>

            {{-- ── Image ── --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Photo *</label>
                <p style="color:#888; font-size:0.85rem; margin-bottom:10px;">JPEG, PNG or WEBP, max 4 MB</p>
                <input type="file" name="image" accept="image/*" required id="image-input"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:white;"
                    onchange="previewImage(event)">

                <div id="image-preview-wrapper"
                    style="margin-top:14px; display:none; text-align:center; border:1px dashed #ffccbc; padding:10px; border-radius:10px; background:#fffaf9;">
                    <p style="font-size:0.8rem; color:#ed5528; margin-bottom:8px; font-weight:bold;">Preview:</p>
                    <img id="image-preview" src="" alt="Preview"
                        style="max-width:100%; max-height:240px; border-radius:8px;">
                </div>
            </div>

            <hr style="border:none; border-top:1px solid #ffd2b3; margin:30px 0;">

            {{-- ── Contact Info ── --}}
            <h3 style="margin-bottom:6px; color:#ed5528;">Contact Information</h3>
            <p style="color:#888; font-size:0.85rem; margin-bottom:18px;">
                Approved adopters will see this contact info. Pre-filled from your profile — you can change it for this
                listing only.
            </p>

            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Phone *</label>
                <input type="tel" name="contact_phone" required maxlength="30"
                    value="{{ old('contact_phone', $defaultPhone) }}" placeholder="+20 1XX XXX XXXX"
                    style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px;">
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">Email *</label>
                <input type="email" name="contact_email" required maxlength="150"
                    value="{{ old('contact_email', $defaultEmail) }}" placeholder="example@example.com"
                    style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px;">
            </div>

            <div style="text-align:right;">
                <a href="{{ route('adopt') }}"
                    style="padding:12px 24px; background:white; color:#666; border:1px solid #ccc; border-radius:8px; text-decoration:none; font-weight:600; margin-right:10px;">
                    Cancel
                </a>
                <button type="submit"
                    style="padding:12px 32px; background:#ed5528; color:white; border:none; border-radius:8px; font-weight:700; font-size:1rem; cursor:pointer;">
                    Submit Listing
                </button>
            </div>
        </form>

        <p style="text-align:center; color:#888; font-size:0.85rem; margin-top:16px;">
            <i class="fas fa-info-circle"></i>
            Your listing won't be visible publicly until an admin approves it.
        </p>

    </div>

    <footer class="footer">
        <div class="footer-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Anis Logo">
            <h1>Anis</h1>
        </div>
        <div class="footer-links">
            <div class="footer-col">
                <h3>Terms & Conditions</h3>
                <a href="{{ route('policy.adoption') }}">Adoption Policy</a>
                <a href="{{ route('policy.report') }}">Report policy</a>
            </div>
            <div class="footer-col">
                <h3>About us</h3>
                <a href="{{ route('learn') }}">FAQS</a>
                <a href="{{ route('learn') }}">Learn More</a>
            </div>
            <div class="footer-col">
                <h3>Contact US</h3>
               <div class="socials">
                    <a href="https://www.instagram.com/anis.supp/" target="_blank">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                     <a href="https://www.facebook.com/anis.to.sup/" target="_blank">
                    <i class="fa-brands fa-facebook"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // ── Image preview ────────────────────────────────────────
        function previewImage(e) {
            const file = e.target.files[0];
            const wrap = document.getElementById('image-preview-wrapper');
            const img = document.getElementById('image-preview');
            if (file) {
                img.src = URL.createObjectURL(file);
                wrap.style.display = 'block';
            } else {
                wrap.style.display = 'none';
            }
        }

        // ── Radio pill highlight (type + gender) ────────────────
        function refreshPills() {
            document.querySelectorAll('.type-radio').forEach(r => {
                const pill = r.nextElementSibling;
                if (!pill) return;
                if (r.checked) {
                    pill.style.background = '#ed5528';
                    pill.style.color = 'white';
                } else {
                    pill.style.background = 'white';
                    pill.style.color = '#ed5528';
                }
            });
            document.querySelectorAll('.gender-radio').forEach(r => {
                const pill = r.nextElementSibling;
                if (!pill) return;
                if (r.checked) {
                    pill.style.background = '#ed5528';
                    pill.style.color = 'white';
                } else {
                    pill.style.background = 'white';
                    pill.style.color = '#ed5528';
                }
            });
        }
        document.querySelectorAll('.type-radio, .gender-radio').forEach(r => {
            r.addEventListener('change', refreshPills);
        });
        refreshPills();
    </script>

</body>

</html>
