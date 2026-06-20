<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ANIS</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
</head>

<body>

    <nav class="nav-bar">
        <a href="{{ route('home') }}" class="logo_name" style="text-decoration:none; color:inherit; cursor:pointer;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="nav_logo">
            <span>Anis</span>
        </a>

        <ul>
            <li><a class="home_nav" href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('report') }}">Report</a></li>
            <li><a href="{{ route('findpet') }}">Find My Pet</a></li>
            <li><a href="{{ route('adopt') }}">Adoption center</a></li>
            <li><a href="{{ route('learn') }}">Learn more</a></li>
        </ul>

        <div class="auth-buttons">
            @if (Auth::guard('web')->check() || Auth::guard('shelter')->check())
                @include('partials.notification-bell')
                @php
                    $homeNavUser = Auth::guard('shelter')->check() ? Auth::guard('shelter')->user() : Auth::user();
                    $homeNavLogout = Auth::guard('shelter')->check() ? 'shelter.logout' : 'logout';
                @endphp
                <a href="{{ route('profile') }}" class="profile-icon">
                    <i class="fas fa-user"></i>
                    <span class="profile-name">{{ $homeNavUser->name }}</span>
                </a>
                <form method="POST" action="{{ route($homeNavLogout) }}" style="margin-left:15px; display:inline;">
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

        <div class="header">
            <div class="h_btn">
                <div class="h2">
                    <h1>Connecting hearts</h1>
                    <h1>Saving Lives</h1>
                </div>
                <a href="{{ route('adopt') }}">
                    <button class="button1">Adopt</button>
                </a>
                <a href="{{ route('report') }}">
                    <button class="button2">Report Stray</button>
                </a>
            </div>
        </div>

        <div class="statistics">
            <div class="box_s">
                <h1>+500</h1>
                <p>Animals have been rescued</p>
            </div>
            <div class="box_s">
                <h1>+200</h1>
                <p>Animals have been adopted</p>
            </div>
            <div class="box_s">
                <h1>+400</h1>
                <p>Animals waiting to be adopted</p>
            </div>
        </div>

   <section>
    <h1>Our services</h1>
    <div class="services">
        <div>
            <span>Smart stray report</span><i class="fa-solid fa-bell"></i>
            <p>Report injured, lost, or abandoned animals in seconds. Our AI photo validator ensures every report is correctly classified, so rescuers find what they need fast.</p>
            <a href="{{ route('report') }}"><button>Report</button></a>
        </div>
        <div>
            <span>Find your lost pet</span><i class="fa-solid fa-magnifying-glass"></i>
            <p>Upload a photo of your missing pet and our AI image-matching engine searches across every stray report to find visual matches in real time.</p>
            <a href="{{ route('findpet') }}"><button>Find My Pet</button></a>
        </div>
        <div>
            <span>Pet adoption center</span><i class="fa-solid fa-paw"></i>
            <p>Browse adoptable pets posted by users and verified shelters. Submit an adoption request and connect directly with the owner once approved.</p>
            <a href="{{ route('adopt') }}"><button>Adopt</button></a>
        </div>
        <div>
            <span>AI chatbot support</span><i class="fa-solid fa-robot"></i>
            <p>Instant answers to FAQs, pet care tips, and quick guidance available 24/7 through our intelligent assistant.</p>
            <a href="{{ route('learn') }}"><button>Chat with ANIS bot</button></a>
        </div>
    </div>
</section>

        <div class="who_are_we">
            <img src="{{ asset('images/who_we_are.png') }}" alt="img">
            <div class="text">
                <h1>Who we are?</h1>
                <p>At <span class="highlight">ANIS</span>, we believe every animal deserves a safe home, a loving
                    family, and a life filled with kindness.</p>
                <p>Our <span class="highlight">Mission</span> is to rescue, protect, and rehome animals in need, while
                    educating the community on responsible pet care.</p>
                <p>We work every day to:</p>
                <ul>
                    <li>Provide shelter, medical attention, and emotional support for abandoned or injured animals.</li>
                    <li>Connect pets with compassionate adopters who can offer them permanent, loving homes.</li>
                    <li>Spread awareness about pet health, training, and responsible ownership.</li>
                    <li>Equip the community with resources, guidance, and specialized rescue programs.</li>
                </ul>
                <p>Whether you're looking to adopt, volunteer, or learn more about pet care, we are here to help.<br>
                    Together, we can give every animal the chance they deserve.</p>
            </div>
        </div>

        <div class="join_us">
            <h1>Join <span class="highlight">Us</span></h1>
            <div class="box_j">
                <div>
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    <h2>Become <span class="highlight">Volunteer</span></h2>
                    <p>Be a part of our community, give the animals some of your time.</p>
                </div>
                <div>
                    <i class="fa-solid fa-fish"></i>
                    <h2>Sponsor <span class="highlight">Meals</span></h2>
                    <p>You can help us feed all our lovely animals.</p>
                </div>
                <div>
                    <i class="fa-solid fa-bone"></i>
                    <h2>Animals <span class="highlight">Adopt</span></h2>
                    <p>Every pet deserves a loving home and family.</p>
                </div>
            </div>
        </div>

        <div class="help_us">
            <div class="help_us_text">
                <h1>Help us protect <span class="highlight">Stray</span> animals</h1>
                <img src="{{ asset('images/report.png') }}">
                <p>Every day, countless stray animals wander our streets alone, hungry,
                    scared, and searching for safety. A single report from you can make the difference…</p>
                <a href="{{ route('report') }}"><button>Report</button></a>
            </div>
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
