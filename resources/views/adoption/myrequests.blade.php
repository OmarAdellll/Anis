<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Adoption Requests — Anis</title>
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
       @include('partials.profile-sidebar', ['active' => 'requests'])

        <main class="claims-content">
            <div class="content-header">
                <h1>My Adoption Requests</h1>
                <p>Pets you've requested to adopt. Approved requests will show the owner's contact info.</p>
            </div>

            @if(session('success'))
                <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:8px; margin-top:20px;">
                     {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div style="background:#f8d7da; color:#721c24; padding:12px 20px; border-radius:8px; margin-top:20px;">
                    @foreach($errors->all() as $error)
                        <p style="margin:0"> {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if($requests->isEmpty())
                <div class="empty-claims" style="text-align:center; padding:60px 20px;">
                    <i class="fa-solid fa-paper-plane" style="font-size:50px; color:#ed5528; margin-bottom:15px;"></i>
                    <p>You haven't requested to adopt any pets yet.</p>
                    <p><a href="{{ route('adopt') }}" style="color:#ed5528; font-weight:bold;">Browse available pets</a></p>
                </div>
            @else
                <div style="margin-top:24px; display:flex; flex-direction:column; gap:18px;">
                    @foreach($requests as $req)
                        @php
                            $listing = $req->listing;
                            $imgUrl = $listing && $listing->image
                                ? asset('storage/'.$listing->image)
                                : asset('images/placeholder-pet.jpg');

                            $statusInfo = match($req->status) {
                                'pending'  => ['Pending owner review', '#b08400', '⏳'],
                                'approved' => ['Approved!', '#28a745', '✓'],
                                'rejected' => ['Rejected', '#dc3545', '✗'],
                                default    => [$req->status, '#666', ''],
                            };
                        @endphp

                        <div style="border:1px solid #eee; border-radius:14px; padding:18px; background:white; display:flex; gap:18px; align-items:flex-start; flex-wrap:wrap;">
                            <img src="{{ $imgUrl }}"
                                 style="width:120px; height:120px; object-fit:cover; border-radius:10px; flex-shrink:0;">

                            <div style="flex:1; min-width:250px;">
                                <h3 style="margin:0 0 6px; color:#333;">
                                    {{ $listing ? $listing->name : 'Listing deleted' }}
                                </h3>
                                @if($listing)
                                    <p style="margin:0 0 8px; color:#666; font-size:0.9rem;">
                                        {{ ucfirst($listing->animal_type) }}
                                        @if($listing->breed) · {{ $listing->breed }} @endif
                                        · {{ ucfirst($listing->gender) }}
                                    </p>
                                @endif

                                <p style="margin:6px 0; color:{{ $statusInfo[1] }}; font-weight:600;">
                                    {{ $statusInfo[2] }} {{ $statusInfo[0] }}
                                </p>

                                <p style="margin:6px 0; font-size:0.85rem; color:#888;">
                                    <i class="far fa-clock"></i> Requested {{ $req->created_at->diffForHumans() }}
                                    @if($req->reviewed_at)
                                        · Reviewed {{ $req->reviewed_at->diffForHumans() }}
                                    @endif
                                </p>

                                @if($req->message)
                                    <div style="background:#f9f9f9; padding:10px; border-radius:6px; font-size:0.85rem; margin-top:10px;">
                                        <strong>Your message:</strong><br>
                                        {{ $req->message }}
                                    </div>
                                @endif

                                {{-- Show owner's contact info if approved --}}
                                @if($req->status === 'approved' && $listing)
                                    <div style="background:#f1faf3; padding:12px; border-radius:8px; margin-top:12px; border:1px solid #cfe9d3;">
                                        <p style="margin:0 0 8px; color:#28a745; font-weight:600;">
                                            <i class="fas fa-check-circle"></i> Contact the owner
                                        </p>
                                        <p style="margin:4px 0; font-size:0.9rem;">
                                            <strong>{{ $listing->ownerName() }}</strong>
                                            <span style="font-size:11px; color:#999;">({{ $listing->ownerKind() }})</span>
                                        </p>
                                        <p style="margin:4px 0; font-size:0.9rem;">
                                            <i class="fas fa-envelope"></i> {{ $listing->contact_email }}
                                        </p>
                                        <p style="margin:4px 0; font-size:0.9rem;">
                                            <i class="fas fa-phone"></i> {{ $listing->contact_phone }}
                                        </p>
                                    </div>
                                @endif

                                {{-- Cancel button for pending requests --}}
                                @if($req->status === 'pending')
                                    <form method="POST" action="{{ route('adopt.request.destroy', $req) }}"
                                          style="margin-top:12px;"
                                          onsubmit="return confirm('Cancel this adoption request?');">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                style="background:white; border:1px solid #dc3545; color:#dc3545; padding:8px 16px; border-radius:8px; cursor:pointer; font-weight:600;">
                                            <i class="fas fa-times"></i> Cancel Request
                                        </button>
                                    </form>
                                @endif
                            </div>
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