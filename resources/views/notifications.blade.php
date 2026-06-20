<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications — Anis</title>
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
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
            @endauth
        </div>
    </nav>

    <div class="main-container">
        @include('partials.profile-sidebar', ['active' => 'notifications'])

        <main class="claims-content">
            <div class="content-header" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
                <div>
                    <h1>Notifications</h1>
                    <p>Stay up to date with what's happening across your reports, rescues, and adoptions.</p>
                </div>

                @if($notifications->isNotEmpty())
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        @if($notifications->whereNull('read_at')->isNotEmpty())
                            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                                @csrf
                                <button type="submit"
                                        style="background:white; border:1px solid #ed5528; color:#ed5528; padding:8px 16px; border-radius:8px; cursor:pointer; font-weight:600;">
                                    <i class="fas fa-check-double"></i> Mark all read
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('notifications.clearAll') }}"
                              onsubmit="return confirm('Delete ALL your notifications? This cannot be undone.');">
                            @csrf
                            <button type="submit"
                                    style="background:white; border:1px solid #dc3545; color:#dc3545; padding:8px 16px; border-radius:8px; cursor:pointer; font-weight:600;">
                                Clear all
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            @if(session('success'))
                <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:8px; margin-top:20px;">
                     {{ session('success') }}
                </div>
            @endif

            @if($notifications->isEmpty())
                <div class="empty-claims" style="text-align:center; padding:60px 20px;">
                    <i class="fa-solid fa-bell-slash" style="font-size:50px; color:#ed5528; margin-bottom:15px;"></i>
                    <p>No notifications yet.</p>
                    <p style="color:#999;">You'll be notified here when something happens.</p>
                </div>
            @else
                <div style="margin-top:24px; display:flex; flex-direction:column; gap:10px;">
                    @foreach($notifications as $n)
                        @php
                            $isRead = $n->read_at !== null;

                            // Map color name to actual hex
                            $colorMap = [
                                'green'  => '#28a745',
                                'red'    => '#dc3545',
                                'orange' => '#ed5528',
                                'gray'   => '#6c757d',
                            ];
                            $color = $colorMap[$n->color] ?? '#ed5528';

                            $icon = $n->icon ?: 'fa-bell';
                        @endphp

                        <div style="display:flex; gap:14px; padding:16px; border:1px solid #eee; border-left:4px solid {{ $color }}; border-radius:10px; background:{{ $isRead ? '#fafafa' : '#fff' }}; align-items:flex-start;">
                            {{-- Icon --}}
                            <div style="flex-shrink:0; width:42px; height:42px; border-radius:50%; background:{{ $color }}22; color:{{ $color }}; display:flex; align-items:center; justify-content:center; font-size:1.1rem;">
                                <i class="fas {{ $icon }}"></i>
                            </div>

                            {{-- Body (clickable if there's a link) --}}
                            <div style="flex:1; min-width:0;">
                                @if($n->link)
                                    <form method="POST" action="{{ route('notifications.open', $n) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit"
                                                style="background:none; border:none; padding:0; cursor:pointer; text-align:left; width:100%;">
                                            <p style="margin:0 0 4px; font-weight:{{ $isRead ? '500' : '700' }}; color:#333;">
                                                {{ $n->title }}
                                                @if(!$isRead)
                                                    <span style="display:inline-block; width:8px; height:8px; background:{{ $color }}; border-radius:50%; margin-left:6px;"></span>
                                                @endif
                                            </p>
                                            @if($n->body)
                                                <p style="margin:0 0 4px; color:#666; font-size:0.9rem;">{{ $n->body }}</p>
                                            @endif
                                            <p style="margin:0; color:#999; font-size:0.75rem;">
                                                <i class="far fa-clock"></i> {{ $n->created_at->diffForHumans() }}
                                            </p>
                                        </button>
                                    </form>
                                @else
                                    <p style="margin:0 0 4px; font-weight:{{ $isRead ? '500' : '700' }}; color:#333;">
                                        {{ $n->title }}
                                        @if(!$isRead)
                                            <span style="display:inline-block; width:8px; height:8px; background:{{ $color }}; border-radius:50%; margin-left:6px;"></span>
                                        @endif
                                    </p>
                                    @if($n->body)
                                        <p style="margin:0 0 4px; color:#666; font-size:0.9rem;">{{ $n->body }}</p>
                                    @endif
                                    <p style="margin:0; color:#999; font-size:0.75rem;">
                                        <i class="far fa-clock"></i> {{ $n->created_at->diffForHumans() }}
                                    </p>
                                @endif
                            </div>

                            {{-- Delete button --}}
                            <form method="POST" action="{{ route('notifications.destroy', $n) }}" style="flex-shrink:0;">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        title="Delete"
                                        style="background:none; border:none; color:#aaa; cursor:pointer; padding:4px 8px;"
                                        onclick="return confirm('Delete this notification?');">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>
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