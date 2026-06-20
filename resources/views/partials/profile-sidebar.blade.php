{{-- 
  Shared profile sidebar.
  Usage: @include('partials.profile-sidebar', ['active' => 'profile'])
  Valid 'active' values: profile, reports, rescues, listings, requests, pets
--}}

@php
    use App\Models\RescueClaim;
    use App\Models\AdoptionListing;
    use App\Models\AdoptionRequest;

    $webId     = Auth::guard('web')->id();
    $shelterId = Auth::guard('shelter')->id();

    // ── My Rescues badge: pending claims missing proof ──
    $pendingRescuesCount = 0;
    if ($webId || $shelterId) {
        $pendingRescuesCount = RescueClaim::where('status', 'pending')
            ->whereNull('proof_image')
            ->where(function ($q) use ($webId, $shelterId) {
                if ($webId)     $q->orWhere('user_id', $webId);
                if ($shelterId) $q->orWhere('shelter_id', $shelterId);
            })
            ->count();
    }

    // ── My Listings badge: pending requests on YOUR listings (action needed) ──
    $pendingListingRequestsCount = 0;
    if ($webId) {
        $pendingListingRequestsCount = AdoptionRequest::where('status', 'pending')
            ->whereHas('listing', function ($q) use ($webId) {
                $q->where('user_id', $webId);
            })
            ->count();
    } elseif ($shelterId) {
        $pendingListingRequestsCount = AdoptionRequest::where('status', 'pending')
            ->whereHas('listing', function ($q) use ($shelterId) {
                $q->where('shelter_id', $shelterId);
            })
            ->count();
    }

    // ── My Adoption Requests badge: requests YOU sent that just got approved ──
    $approvedRequestsCount = 0;
    if ($webId || $shelterId) {
        $approvedRequestsCount = AdoptionRequest::where('status', 'approved')
            ->where(function ($q) use ($webId, $shelterId) {
                if ($webId)     $q->orWhere('user_id', $webId);
                if ($shelterId) $q->orWhere('shelter_id', $shelterId);
            })
            ->count();
    }
@endphp

<aside class="sidebar">
    <h2>Profile Management</h2>
    <div class="side-menu">
        <a href="{{ route('profile') }}" class="side-item {{ ($active ?? '') === 'profile' ? 'active' : '' }}">
            <i class="fa-regular fa-user"></i> Account
        </a>

        <a href="{{ route('report', ['mine' => 1]) }}" class="side-item {{ ($active ?? '') === 'reports' ? 'active' : '' }}">
            <i class="fa-solid fa-circle-exclamation"></i> My Reports
        </a>

        <a href="{{ route('myclaims') }}" class="side-item {{ ($active ?? '') === 'rescues' ? 'active' : '' }}">
            <i class="fa-solid fa-hand-holding-heart"></i> My Rescues
            @if($pendingRescuesCount > 0)
                <span style="display:inline-block; margin-left:8px; padding:2px 8px; background:#ed5528; color:white; border-radius:10px; font-size:0.75rem; font-weight:700;">
                    {{ $pendingRescuesCount }}
                </span>
            @endif
        </a>

        <a href="{{ route('adopt.mine') }}" class="side-item {{ ($active ?? '') === 'listings' ? 'active' : '' }}">
            <i class="fa-solid fa-paw"></i> My Listings
            @if($pendingListingRequestsCount > 0)
                <span style="display:inline-block; margin-left:8px; padding:2px 8px; background:#ed5528; color:white; border-radius:10px; font-size:0.75rem; font-weight:700;">
                    {{ $pendingListingRequestsCount }}
                </span>
            @endif
        </a>

        <a href="{{ route('adopt.requests.mine') }}" class="side-item {{ ($active ?? '') === 'requests' ? 'active' : '' }}">
            <i class="fa-solid fa-paper-plane"></i> My Adoption Requests
            @if($approvedRequestsCount > 0)
                <span style="display:inline-block; margin-left:8px; padding:2px 8px; background:#28a745; color:white; border-radius:10px; font-size:0.75rem; font-weight:700;">
                    {{ $approvedRequestsCount }}
                </span>
            @endif
        </a>

        <a href="{{ route('mypets') }}" class="side-item {{ ($active ?? '') === 'pets' ? 'active' : '' }}">
            <i class="fa-solid fa-dog"></i> My Pets
        </a>
    </div>
</aside>