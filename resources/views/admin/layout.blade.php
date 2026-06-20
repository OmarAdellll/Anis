<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ANIS Admin — @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

{{-- ── Admin Nav ── --}}
<nav>
   <a href="{{ route('admin.dashboard') }}" style="text-decoration:none; color:inherit; cursor:pointer; display:flex; align-items:center; gap:10px;">
       <img src="{{ asset('images/logo.png') }}" alt="logo" ...>
       <span>Anis</span>
   </a>

    <div class="nav-auth">
        <a href="{{ route('profile') }}" class="profile-icon">
            <i class="fas fa-user-shield"></i>
            <span class="profile-name">{{ Auth::user()->name }}</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin-left:15px; display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>

{{-- ── Main Layout ── --}}
<div class="main-container">

    {{-- Sidebar --}}
    <aside class="sidebar">
        <h2>Admin Panel</h2>
        <div class="side-menu">

            <span class="side-section-label">Overview</span>
            <a href="{{ route('admin.dashboard') }}"
               class="side-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>

            <span class="side-section-label">Users</span>
            <a href="{{ route('admin.users') }}"
               class="side-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <i class="fas fa-users"></i> All Users
            </a>

            <span class="side-section-label">Shelters</span>
            <a href="{{ route('admin.shelters') }}"
               class="side-item {{ request()->routeIs('admin.shelters') ? 'active' : '' }}">
                <i class="fas fa-building"></i> All Shelters
                @php $pendingCount = \App\Models\Shelter::where('status','pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="side-badge">{{ $pendingCount }}</span>
                @endif
            </a>

            <span class="side-section-label">Content</span>

            <a href="{{ route('admin.reports') }}"
               class="side-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i> Stray Reports
            </a>

            <a href="{{ route('admin.claims') }}"
               class="side-item {{ request()->routeIs('admin.claims') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-heart"></i> Rescue Claims
                @php
                    $pendingClaimsCount = \App\Models\RescueClaim::where('status', 'pending')
                                            ->whereNotNull('proof_image')->count();
                @endphp
                @if($pendingClaimsCount > 0)
                    <span class="side-badge">{{ $pendingClaimsCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.adoption-listings') }}"
               class="side-item {{ request()->routeIs('admin.adoption-listings') ? 'active' : '' }}">
                <i class="fas fa-paw"></i> Adoption Listings
                @php
                    $pendingListingsCount = \App\Models\AdoptionListing::where('status', 'pending_approval')->count();
                @endphp
                @if($pendingListingsCount > 0)
                    <span class="side-badge">{{ $pendingListingsCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.adoption-requests') }}"
               class="side-item {{ request()->routeIs('admin.adoption-requests') ? 'active' : '' }}">
                <i class="fas fa-paper-plane"></i> Adoption Requests
            </a>
        </div>
    </aside>

    {{-- Content --}}
    <main class="content-area">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>
</div>

</body>
</html>