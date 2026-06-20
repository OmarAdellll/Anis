<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Adoption Policy — Anis</title>
    <link rel="stylesheet" href="{{ asset('css/learn.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
            <li><a href="{{ route('learn') }}">Learn more</a></li>
        </ul>

        <div class="nav-auth">
            @if (Auth::guard('web')->check() || Auth::guard('shelter')->check())
                @include('partials.notification-bell')
                @php
                    $navUser   = Auth::guard('shelter')->check() ? Auth::guard('shelter')->user() : Auth::user();
                    $navLogout = Auth::guard('shelter')->check() ? 'shelter.logout' : 'logout';
                @endphp
                <a href="{{ route('profile') }}" class="profile-icon">
                    <i class="fas fa-user"></i>
                    <span class="profile-name">{{ $navUser->name }}</span>
                </a>
                <form method="POST" action="{{ route($navLogout) }}" style="margin-left:15px; display:inline;">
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
        <h2>Adoption Policy</h2>

        <div class="guide-section">
            <h3>Anis Adoption Guidelines</h3>
            <ol>
                <li>Eligibility
                    <p>Adopters must be 18 years or older and able to provide a safe, permanent home for the animal.</p>
                </li>
                <li>Application Review
                    <p>Each adoption request is reviewed by the listing owner (user or shelter). Approval is based on the suitability of the home and lifestyle.</p>
                </li>
                <li>Pre-Adoption Verification
                    <p>The owner may request additional information or arrange a meeting before approving the adoption.</p>
                </li>
                <li>Adoption Fees
                    <p>Anis itself does not charge any adoption fee. Some shelters may charge a small fee to cover medical checkups, vaccinations, or spay/neuter procedures.</p>
                </li>
                <li>Responsibility After Adoption
                    <p>Once a pet is adopted, the new owner is fully responsible for its food, healthcare, vaccinations, and welfare.</p>
                </li>
                <li>No Resale or Abandonment
                    <p>Animals adopted through Anis must not be resold, used commercially, or abandoned. Violations may result in account banning.</p>
                </li>
                <li>Right to Refuse
                    <p>Both the platform admins and the listing owner reserve the right to refuse any adoption request without disclosing the reason.</p>
                </li>
                <li>Returning an Adopted Pet
                    <p>If you can no longer care for the pet, contact the original owner or a partnered shelter before considering any other option.</p>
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

    @include('partials.chatbot')
</body>
</html>