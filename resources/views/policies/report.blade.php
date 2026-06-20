<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Report Policy — Anis</title>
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
        <h2>Report Policy</h2>

        <div class="guide-section">
            <h3>Anis Stray Reporting Guidelines</h3>
            <ol>
                <li>Truthful Reports Only
                    <p>Only submit reports about animals you have personally seen. False or fabricated reports may lead to account banning.</p>
                </li>
                <li>Required Photo
                    <p>Every report must include a clear, recent photo of the animal. Photos that do not match the reported animal type may be auto-rejected by our AI system.</p>
                </li>
                <li>Accurate Location
                    <p>Provide the most accurate location possible — governorate, neighborhood, and (when safe) GPS coordinates. This is critical for rescuers to reach the animal in time.</p>
                </li>
                <li>Safety First
                    <p>Never put yourself or others at risk to take a photo or stay near a distressed animal. If an animal is dangerous or aggressive, mention it in the condition tags.</p>
                </li>
                <li>One Report Per Animal
                    <p>Avoid duplicate reports of the same animal in the same location. Check existing reports before submitting a new one.</p>
                </li>
                <li>Rescue Claims
                    <p>If you commit to rescuing an animal via the "Rescue Now" button, you have 2 hours to upload proof of rescue. Failing to do so will release the report back to the public.</p>
                </li>
                <li>No Misuse
                    <p>This platform is for genuine animal welfare reports only. Using it for pranks, advertising, or unrelated purposes is prohibited.</p>
                </li>
                <li>Privacy
                    <p>Do not include identifying information of other people in your report descriptions or photos.</p>
                </li>
                <li>Moderation
                    <p>Platform admins may edit or remove reports that violate these guidelines.</p>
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