<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Listings — Anis</title>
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
      @include('partials.profile-sidebar', ['active' => 'listings'])

        <main class="claims-content">
            <div class="content-header">
                <h1>My Adoption Listings</h1>
                <p>Pets you've put up for adoption. Approve or reject incoming requests below each listing.</p>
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

            @if($listings->isEmpty())
                <div class="empty-claims" style="text-align:center; padding:60px 20px;">
                    <i class="fa-solid fa-paw" style="font-size:50px; color:#ed5528; margin-bottom:15px;"></i>
                    <p>You haven't listed any pets for adoption yet.</p>
                    <p><a href="{{ route('adopt.add') }}" style="color:#ed5528; font-weight:bold;">Create your first listing</a></p>
                </div>
            @else
                <div style="margin-top:24px; display:flex; flex-direction:column; gap:20px;">
                    @foreach($listings as $listing)
                        @php
                            $imgUrl = $listing->image ? asset('storage/'.$listing->image) : asset('images/placeholder-pet.jpg');
                            $statusLabel = match($listing->status) {
                                'pending_approval'    => '⏳ Pending admin approval',
                                'available'           => '✓ Available — accepting requests',
                                'adoption_in_progress'=> '🤝 Adoption in progress',
                                'adopted'             => 'Adopted',
                                'rejected'            => '✗ Rejected by admin',
                                default               => $listing->status,
                            };
                            $statusColor = match($listing->status) {
                                'pending_approval'    => '#b08400',
                                'available'           => '#28a745',
                                'adoption_in_progress'=> '#ed5528',
                                'adopted'             => '#28a745',
                                'rejected'            => '#dc3545',
                                default               => '#666',
                            };
                        @endphp

                        <div style="border:1px solid #eee; border-radius:14px; overflow:hidden; background:white;">
                            {{-- Listing summary --}}
                            <div style="display:flex; gap:20px; padding:20px; background:#fafafa; border-bottom:1px solid #eee; align-items:flex-start;">
                                <img src="{{ $imgUrl }}"
                                     style="width:140px; height:140px; object-fit:cover; border-radius:10px; flex-shrink:0;">
                                <div style="flex:1;">
                                    <h2 style="margin:0 0 6px; color:#333;">{{ $listing->name }}</h2>
                                    <p style="margin:0 0 6px; color:#666; font-size:0.9rem;">
                                        {{ ucfirst($listing->animal_type) }}
                                        @if($listing->breed) · {{ $listing->breed }} @endif
                                        · {{ ucfirst($listing->gender) }}
                                        @if($listing->age_months) · {{ $listing->age_months }} months @endif
                                    </p>
                                    <p style="margin:0 0 10px; color:{{ $statusColor }}; font-weight:600;">
                                        {{ $statusLabel }}
                                    </p>
                                    <p style="margin:0; font-size:0.85rem; color:#888;">
                                        <i class="far fa-clock"></i> Listed {{ $listing->created_at->diffForHumans() }}
                                    </p>
                                </div>

                                <div style="display:flex; flex-direction:column; gap:8px;">
                                    @if($listing->status === 'adoption_in_progress')
                                        <form method="POST" action="{{ route('adopt.markAdopted', $listing) }}"
                                              onsubmit="return confirm('Mark this listing as fully adopted? The pet will no longer appear publicly.');">
                                            @csrf
                                            <button type="submit"
                                                    style="background:#28a745; color:white; border:none; padding:10px 16px; border-radius:8px; cursor:pointer; font-weight:600; white-space:nowrap;">
                                                <i class="fas fa-check"></i> Mark as Adopted
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button"
                                            onclick="askDelete('{{ route('adopt.destroy', $listing) }}', '{{ addslashes($listing->name) }}')"
                                            style="background:#dc3545; color:white; border:none; padding:10px 16px; border-radius:8px; cursor:pointer; font-weight:600; white-space:nowrap;">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </div>

                            {{-- Approved request (contact info) --}}
                            @if($listing->approvedRequest)
                                @php $appr = $listing->approvedRequest; @endphp
                                <div style="padding:20px; background:#f1faf3; border-bottom:1px solid #eee;">
                                    <h3 style="margin:0 0 10px; color:#28a745;">
                                        <i class="fas fa-check-circle"></i> Approved adopter
                                    </h3>
                                    <p style="margin:4px 0;">
                                        <strong>{{ $appr->requesterName() }}</strong>
                                        <span style="font-size:11px; color:#999;">({{ $appr->requesterKind() }})</span>
                                    </p>
                                    @if($appr->requesterEmail())
                                        <p style="margin:4px 0; font-size:0.9rem;">
                                            <i class="fas fa-envelope"></i> {{ $appr->requesterEmail() }}
                                        </p>
                                    @endif
                                    @if($appr->requesterPhone())
                                        <p style="margin:4px 0; font-size:0.9rem;">
                                            <i class="fas fa-phone"></i> {{ $appr->requesterPhone() }}
                                        </p>
                                    @endif
                                    @if($appr->message)
                                        <div style="background:white; padding:10px; border-radius:6px; font-size:0.9rem; margin-top:10px;">
                                            <strong>Their message:</strong><br>
                                            {{ $appr->message }}
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- Pending requests --}}
                            @if($listing->status === 'available' && $listing->pendingRequests->isNotEmpty())
                                <div style="padding:20px;">
                                    <h3 style="margin:0 0 14px; color:#333; font-size:1rem;">
                                        <i class="fas fa-paper-plane" style="color:#ed5528;"></i>
                                        Pending requests ({{ $listing->pendingRequests->count() }})
                                    </h3>
                                    <div style="display:flex; flex-direction:column; gap:12px;">
                                        @foreach($listing->pendingRequests as $req)
                                            <div style="border:1px solid #eee; border-radius:10px; padding:14px; background:#fff;">
                                                <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                                                    <i class="fas fa-{{ $req->user_id ? 'user' : 'building' }}" style="color:#ed5528;"></i>
                                                    <strong>{{ $req->requesterName() }}</strong>
                                                    <span style="font-size:11px; color:#999;">({{ $req->requesterKind() }})</span>
                                                    <span style="margin-left:auto; font-size:11px; color:#999;">
                                                        {{ $req->created_at->diffForHumans() }}
                                                    </span>
                                                </div>
                                                <div style="background:#f9f9f9; padding:10px; border-radius:6px; font-size:0.9rem; margin-bottom:10px;">
                                                    {{ $req->message }}
                                                </div>
                                                <div style="display:flex; gap:6px;">
                                                    <form method="POST" action="{{ route('adopt.request.approve', $req) }}"
                                                          style="flex:1;"
                                                          onsubmit="return confirm('Approve this request? The listing will be locked from new requests and contact info will be shared.');">
                                                        @csrf
                                                        <button type="submit"
                                                                style="width:100%; background:#28a745; color:white; border:none; padding:10px; border-radius:8px; cursor:pointer; font-weight:600;">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('adopt.request.reject', $req) }}"
                                                          style="flex:1;"
                                                          onsubmit="return confirm('Reject this request?');">
                                                        @csrf
                                                        <button type="submit"
                                                                style="width:100%; background:#dc3545; color:white; border:none; padding:10px; border-radius:8px; cursor:pointer; font-weight:600;">
                                                            <i class="fas fa-times"></i> Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @elseif($listing->status === 'available')
                                <div style="padding:20px; text-align:center; color:#999; font-size:0.9rem;">
                                    No requests yet. Share your listing!
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </main>
    </div>

    {{-- Delete Modal --}}
    <div id="deleteModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; padding:20px;">
        <div style="background:white; padding:30px; border-radius:14px; width:100%; max-width:420px; text-align:center;">
            <div style="font-size:40px; color:#dc3545; margin-bottom:10px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 style="margin-bottom:10px;">Delete listing?</h3>
            <p style="color:#666; margin-bottom:20px;">
                Delete <strong id="deleteName"></strong>? All pending requests will also be removed.
            </p>
            <div style="display:flex; gap:10px; justify-content:center;">
                <button type="button" onclick="closeDeleteModal()"
                        style="padding:10px 22px; background:white; border:1px solid #ccc; border-radius:8px; cursor:pointer;">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit"
                            style="padding:10px 22px; background:#dc3545; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:500;">
                        Yes, Delete
                    </button>
                </form>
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

    <script>
        function askDelete(url, name) {
            document.getElementById('deleteForm').action = url;
            document.getElementById('deleteName').textContent = name;
            document.getElementById('deleteModal').style.display = 'flex';
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
        document.getElementById('deleteModal').addEventListener('click', e => {
            if (e.target === e.currentTarget) closeDeleteModal();
        });
    </script>
@include('partials.chatbot')
</body>
</html>