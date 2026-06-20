@php
    $activeNav = $activeNav ?? '';

    if (Auth::guard('shelter')->check()) {
        $currentUser  = Auth::guard('shelter')->user();
        $logoutRoute  = 'shelter.logout';
        $isLoggedIn   = true;
    } elseif (Auth::guard('web')->check()) {
        $currentUser  = Auth::user();
        $logoutRoute  = 'logout';
        $isLoggedIn   = true;
    } else {
        $currentUser  = null;
        $logoutRoute  = null;
        $isLoggedIn   = false;
    }
@endphp

<style>
    nav.nav-bar {
        height: 80px;
        display: flex;
        justify-content: space-around;
        align-items: center;
        background-color: #f4e9d8;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    nav.nav-bar a {
        text-decoration: none;
        color: black;
    }
    nav.nav-bar .logo_name {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    nav.nav-bar .nav_logo {
        height: 45px;
        width: 45px;
        display: block;
        float: none;
    }
    nav.nav-bar .logo_name span {
        font-weight: 600;
        font-size: 16px;
    }
    nav.nav-bar ul {
        display: flex;
        list-style: none;
        gap: 55px;
        margin: 0;
        padding: 0;
        align-items: center;
    }
    nav.nav-bar li a:hover {
        color: #ff784f;
    }
    nav.nav-bar .home_nav,
nav.nav-bar .report_nav,
nav.nav-bar .findpet_nav,
nav.nav-bar .adopt_nav,
nav.nav-bar .mypets_nav,
nav.nav-bar .learn_nav {
    color: #ff784f;
}
    }
    nav.nav-bar .auth-buttons {
        display: flex;
        align-items: center;
    }
    nav.nav-bar .auth-buttons button {
        border: 1px solid #ff784f !important;
        background-color: transparent !important;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        border-radius: 5px;
        padding: 5px 25px;
        color: #ff784f !important;
        margin: 5px;
        transition: all 0.2s;
        cursor: pointer;
        font-size: 14px;
    }
    nav.nav-bar .auth-buttons button:hover {
        color: #f4e9d8 !important;
        background-color: #ff784f !important;
    }
    nav.nav-bar .profile-icon {
        position: relative;
        color: #333;
        font-size: 25px;
    }
    nav.nav-bar .profile-icon i {
        cursor: pointer;
        color: #ff784f;
    }
    nav.nav-bar .profile-name {
        position: absolute;
        top: 120%;
        left: 50%;
        color: #333;
        transform: translateX(-50%);
        background-color: #f4e9d8;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 13px;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: 0.3s;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    nav.nav-bar .profile-icon:hover .profile-name {
        opacity: 1;
        visibility: visible;
    }
</style>

<nav class="nav-bar">
    <div class="logo_name">
        <img src="{{ asset('images/logo.png') }}" alt="logo" class="nav_logo">
        <span>Anis</span>
    </div>
    <ul>
        <li><a class="{{ $activeNav === 'home'   ? 'home_nav'   : '' }}" href="{{ route('home') }}">Home</a></li>
        <li><a class="{{ $activeNav === 'report'  ? 'report_nav'  : '' }}" href="{{ route('report') }}">Report</a></li>
<li><a class="{{ $activeNav === 'findpet' ? 'findpet_nav' : '' }}" href="{{ route('findpet') }}">Find My Pet</a></li>
<li><a class="{{ $activeNav === 'adopt'   ? 'adopt_nav'   : '' }}" href="{{ route('adopt') }}">Adoption center</a></li>
        <li><a class="{{ $activeNav === 'learn'  ? 'learn_nav'  : '' }}" href="{{ route('learn') }}">Learn more</a></li>
    </ul>
    <<div class="auth-buttons">
        @if($isLoggedIn)
            @include('partials.notification-bell')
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