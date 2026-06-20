<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Learn</title>
    <link rel="stylesheet" href="{{ asset('css/learn.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>
    <nav>
        <a href="{{ route('home') }}" class="logo_name" style="text-decoration:none; color:inherit; cursor:pointer;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="nav_logo">
            <span>Anis</span>
        </a>

        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('report') }}">Report</a></li>
            <li><a href="{{ route('findpet') }}">Find My Pet</a></li>
            <li><a href="{{ route('adopt') }}">Adoption center</a></li>
            <li><a href="{{ route('learn') }}" class="active-nav">Learn more</a></li>
        </ul>

        <div class="nav-auth">
            @if (Auth::guard('web')->check() || Auth::guard('shelter')->check())
                @include('partials.notification-bell')
                @php
                    $currentUser = Auth::guard('shelter')->check() ? Auth::guard('shelter')->user() : Auth::user();
                    $logoutRoute = Auth::guard('shelter')->check() ? 'shelter.logout' : 'logout';
                @endphp
                <a href="{{ route('profile') }}" class="profile-icon">
                    <i class="fas fa-user"></i>
                    <span class="profile-name">{{ $currentUser->name }}</span>
                </a>
                <form method="POST" action="{{ route($logoutRoute) }}" style="margin-left:15px; display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}"><button>Login</button></a>
                <a href="{{ route('register') }}"><button>Sign Up</button></a>
            @endif
        </div>
    </nav>

    <div class="container">
        <h2>FAQs</h2>

        <div class="faq-box">
            <div class="faq-header">1. How can I report stray animals <span>▾</span></div>
            <div class="faq-content">You can report stray animals directly through our reporting form in the Adoption
                Center.</div>
        </div>

        <div class="faq-box">
            <div class="faq-header">2. How long does it take for reports to be reviewed? <span>▾</span></div>
            <div class="faq-content">Reports are reviewed within 24–48 hours by our rescue team.</div>
        </div>

        <div class="faq-box">
            <div class="faq-header">3. How can I adopt a pet through Anis? <span>▾</span></div>
            <div class="faq-content">You can browse available pets and submit an adoption request through the portal.
            </div>
        </div>

        <div class="faq-box">
            <div class="faq-header">4. Are there any requirements for adoption? <span>▾</span></div>
            <div class="faq-content">Yes, a quick verification process is required to ensure responsible adoption.</div>
        </div>

        <div class="faq-box">
            <div class="faq-header" style="color:#ff6f3c;">5. Are Anis services free? <span>▾</span></div>
            <div class="faq-content">Reporting stray animals is completely free. Adoption is free as well, with only a
                small fee to cover medical checkups and vaccinations.</div>
        </div>

        <div class="guide-section">
            <h3>Anis Safety & Care Guide</h3>
            <ol>
                <li>Approach Stray Animals Calmly
                    <p>Always move slowly and avoid sudden actions. Stray animals may be scared or stressed.</p>
                </li>
                <li>Avoid Physical Contact With Unknown Animals
                    <p>Do not attempt to touch or pick up a stray animal. Leave the handling to trained rescuers.</p>
                </li>
                <li>Provide Water If Possible
                    <p>Offering clean water can help until assistance arrives.</p>
                </li>
                <li>Do Not Chase or Corner Strays
                    <p>This can increase fear and cause the animal to run into unsafe areas.</p>
                </li>
                <li>Record the Exact Location
                    <p>Accurate location details help the rescue team reach the animal quickly.</p>
                </li>
                <li>Take a Clear Photo (If Safe)
                    <p>A photo helps rescuers identify the animal and the situation.</p>
                </li>
                <li>Keep a Safe Distance From Injured Animals
                    <p>Injured animals can act unpredictably. Report immediately and wait for professionals.</p>
                </li>
            </ol>
        </div>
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
        // FAQ accordion
        document.querySelectorAll('.faq-header').forEach(header => {
            header.addEventListener('click', () => {
                const content = header.nextElementSibling;
                content.style.display = content.style.display === 'block' ? 'none' : 'block';
            });
        });
    </script>

    @include('partials.chatbot')
</body>

</html>
