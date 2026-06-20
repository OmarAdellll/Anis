{{-- 
    Notification bell + unread badge.
    Usage: @include('partials.notification-bell')
    Only renders for logged-in users/shelters (not guests, not admins).
--}}
@php
    $bellShow = Auth::guard('web')->check() || Auth::guard('shelter')->check();

    // Don't show bell for admins on user-facing pages
    if ($bellShow && Auth::guard('web')->check() && Auth::user()->role === 'admin') {
        $bellShow = false;
    }

    $bellUnreadCount = 0;
    if ($bellShow) {
        $bellUnreadCount = \App\Models\Notification::forCurrentAuth()
            ->whereNull('read_at')
            ->count();
    }
@endphp

@if($bellShow)
    <a href="{{ route('notifications') }}"
       title="Notifications"
       style="position:relative; display:inline-flex; align-items:center; justify-content:center;
              width:38px; height:38px; border-radius:50%; background:white; color:#ed5528;
              text-decoration:none; border:1px solid #ffd2b3; margin-right:10px;">
        <i class="fas fa-bell"></i>
        @if($bellUnreadCount > 0)
            <span style="position:absolute; top:-4px; right:-4px;
                         min-width:18px; height:18px; padding:0 5px;
                         background:#dc3545; color:white; border-radius:9px;
                         font-size:0.7rem; font-weight:700;
                         display:flex; align-items:center; justify-content:center;
                         border:2px solid white;">
                {{ $bellUnreadCount > 99 ? '99+' : $bellUnreadCount }}
            </span>
        @endif
    </a>
@endif