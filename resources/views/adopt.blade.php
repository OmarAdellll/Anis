<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Adoption Center — Anis</title>
    <link rel="stylesheet" href="{{ asset('css/adoption.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>

    <nav>
        <a href="{{ route('home') }}" class="logo_name" style="text-decoration:none; color:inherit; cursor:pointer;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="nav_logo">
            <span>Anis</span>
        </a>
        <div>
            <ul>
                <li><a class="home_nav" href="{{ route('home') }}">Home</a></li>
                <li><a class="home_nav" href="{{ route('report') }}">Report</a></li>
                <li><a class="home_nav" href="{{ route('findpet') }}">Find My Pet</a></li>
                <li><a class="active-nav" href="{{ route('adopt') }}">Adoption center</a></li>
                <li><a href="{{ route('learn') }}">Learn more</a></li>
            </ul>
        </div>
        <div class="auth-buttons">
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
            @else
                <a href="{{ route('login') }}"><button>Login</button></a>
                <a href="{{ route('register') }}"><button>Sign Up</button></a>
            @endauth
        </div>
    </nav>

    <div class="adoption-callout">
        <h2 class="callout-text">Want to put your pet for Adoption?</h2>
        <a href="{{ route('adopt.add') }}" style="text-decoration:none;">
            <button class="add-button">Add</button>
        </a>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div
            style="max-width:1200px; margin:14px auto 0; padding:12px 20px; background:#d4edda; color:#155724; border-radius:8px;">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div
            style="max-width:1200px; margin:14px auto 0; padding:12px 20px; background:#f8d7da; color:#721c24; border-radius:8px;">
            @foreach ($errors->all() as $error)
                <p style="margin:0"> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <main class="adoption-content" id="adoption-main">
        <aside class="sidebar">
            <div class="search-section">
                <h3>Search for a pet</h3>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="filter-search" placeholder="Search by name...">
                </div>
            </div>

            <div class="filter-section">
                <h3>Filter by:</h3>

                <div class="filter-group">
                    <h4>Type</h4>
                    <label class="checkbox-container">Dog
                        <input type="checkbox" class="filter-type" value="dog">
                        <span class="checkmark"></span>
                    </label>
                    <label class="checkbox-container">Cat
                        <input type="checkbox" class="filter-type" value="cat">
                        <span class="checkmark"></span>
                    </label>
                    <label class="checkbox-container">Bird
                        <input type="checkbox" class="filter-type" value="bird">
                        <span class="checkmark"></span>
                    </label>
                    <label class="checkbox-container">Other
                        <input type="checkbox" class="filter-type" value="other">
                        <span class="checkmark"></span>
                    </label>
                </div>

                <div class="filter-group">
                    <h4>Sex</h4>
                    <label class="checkbox-container">Male
                        <input type="checkbox" class="filter-sex" value="male">
                        <span class="checkmark"></span>
                    </label>
                    <label class="checkbox-container">Female
                        <input type="checkbox" class="filter-sex" value="female">
                        <span class="checkmark"></span>
                    </label>
                </div>
            </div>
        </aside>

        <section class="pet-cards-grid" id="pet-cards-grid">
            @forelse($listings as $listing)
                @php
                    $imgUrl = $listing->image
                        ? asset('storage/' . $listing->image)
                        : asset('images/placeholder-pet.jpg');
                    $ageText = $listing->age_months
                        ? ($listing->age_months >= 12
                            ? floor($listing->age_months / 12) .
                                ' Year' .
                                (floor($listing->age_months / 12) > 1 ? 's' : '')
                            : $listing->age_months . ' Month' . ($listing->age_months > 1 ? 's' : ''))
                        : 'Age unknown';
                @endphp

                <div class="pet-card" data-id="{{ $listing->id }}" data-name="{{ $listing->name }}"
                    data-type="{{ $listing->animal_type }}" data-sex="{{ $listing->gender }}"
                    data-breed="{{ $listing->breed }}" data-age="{{ $ageText }}"
                    data-description="{{ $listing->description }}" data-image="{{ $imgUrl }}"
                    data-owner-name="{{ $listing->ownerName() }}" data-owner-kind="{{ $listing->ownerKind() }}"
                    data-status="{{ $listing->status }}" data-contact-phone="{{ $listing->contact_phone }}"
                    data-contact-email="{{ $listing->contact_email }}"
                    @php
$webId = Auth::guard('web')->id();
                         $shelterId = Auth::guard('shelter')->id();
                         $isOwner = $listing->isOwnedBy($webId, $shelterId);
                         $alreadyRequested = !$isOwner && $listing->requests()
                             ->where('status', 'pending')
                             ->where(function ($q) use ($webId, $shelterId) {
                                 if ($webId)    $q->orWhere('user_id', $webId);
                                 if ($shelterId) $q->orWhere('shelter_id', $shelterId);
                             })
                             ->exists(); @endphp
                    data-is-owner="{{ $isOwner ? '1' : '0' }}"
                    data-already-requested="{{ $alreadyRequested ? '1' : '0' }}"
                    @if ($isOwner) data-delete-url="{{ route('adopt.destroy', $listing) }}"
                         @if ($listing->status === 'adoption_in_progress')
                             data-mark-adopted-url="{{ route('adopt.markAdopted', $listing) }}" @endif
                    @endif
                    @if (!$isOwner && $listing->status === 'available' && !$alreadyRequested) data-request-url="{{ route('adopt.request', $listing) }}" @endif
                    >
                    <div class="pet-image" style="background-image: url('{{ $imgUrl }}');"></div>
                    <div class="pet-info">
                        <p class="pet-name">{{ $listing->name }}</p>
                        <p class="pet-details">{{ $ageText }} • {{ ucfirst($listing->gender) }} •
                            {{ ucfirst($listing->animal_type) }}</p>
                        <p class="pet-distance">
                            @if ($listing->status === 'pending_approval')
                                <span style="color:#b08400;">⏳ Pending admin approval</span>
                            @elseif($listing->status === 'adoption_in_progress')
                                <span style="color:#ed5528;">In progress</span>
                            @elseif($listing->status === 'adopted')
                                <span style="color:#28a745;">✓ Adopted</span>
                            @elseif($listing->status === 'rejected')
                                <span style="color:#dc3545;">Rejected</span>
                            @else
                                <span style="color:#666;">{{ $listing->ownerKind() }}:
                                    {{ $listing->ownerName() }}</span>
                            @endif
                        </p>
                        <button class="view-btn" type="button">View</button>
                    </div>
                </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align:center; padding:60px 20px; color:#666;">
                        <i class="fas fa-paw" style="font-size:50px; color:#ed5528; margin-bottom:15px;"></i>
                        <p>No pets available for adoption right now.</p>
                        <p><a href="{{ route('adopt.add') }}" style="color:#ed5528; font-weight:bold;">Be the first to
                                list one!</a></p>
                    </div>
                @endforelse
            </section>
        </main>

        {{-- ── In-page Pet Detail Panel ────────────────────────────── --}}
        <div id="pet-detail-page" style="display: none; padding: 40px 10%; font-family: 'Roboto', sans-serif;">
            <button onclick="closeDetails()" type="button"
                style="border:none; background:none; color:#ed5528; cursor:pointer; font-weight:bold; margin-bottom:20px; font-size: 1.1rem;">
                <i class="fas fa-arrow-left"></i> Back to Gallery
            </button>

            <div
                style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; gap:20px; flex-wrap:wrap;">
                <div>
                    <h1 id="p-name" style="color: #ed5528; font-size: 3rem; margin: 0;"></h1>
                    <p id="p-sub-details" style="color: #666; font-size: 1.2rem; margin-top:10px;"></p>
                </div>
                <div id="p-actions" style="display:flex; gap:10px; flex-wrap:wrap;"></div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
                <div class="left-col">
                    <img id="p-main-img" src=""
                        style="width: 100%; max-height: 600px; object-fit: cover; border-radius: 20px;" alt="Pet">

                    <div style="margin-top: 40px;">
                        <h2 style="font-size: 1.8rem;">About <span id="p-meet-name"></span></h2>
                        <p id="p-full-desc"
                            style="line-height: 1.8; color: #555; font-size: 1.05rem; margin-top: 15px; white-space:pre-line;">
                        </p>
                    </div>
                </div>

                <div class="right-col">
                    <div
                        style="background: #fffaf9; border: 1px solid #ffe8e2; padding: 30px; border-radius: 20px; position: sticky; top: 20px;">
                        <h4 style="color: #ed5528; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 5px;">
                            Posted by</h4>
                        <p id="p-owner" style="font-weight: bold; margin-bottom: 4px;"></p>
                        <p id="p-owner-kind" style="font-size:0.85rem; color:#888; margin-bottom: 20px;"></p>

                        <h4 style="color: #ed5528; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 5px;">Type
                        </h4>
                        <p id="p-type" style="font-weight: bold; margin-bottom: 20px;"></p>

                        <h4 style="color: #ed5528; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 5px;">
                            Breed</h4>
                        <p id="p-breed" style="font-weight: bold; margin-bottom: 20px;"></p>

                        <h4 style="color: #ed5528; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 5px;">Sex
                        </h4>
                        <p id="p-sex" style="font-weight: bold; margin-bottom: 20px;"></p>

                        <h4 style="color: #ed5528; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 5px;">Age
                        </h4>
                        <p id="p-age" style="font-weight: bold; margin-bottom: 20px;"></p>

                        <h4 style="color: #ed5528; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 5px;">
                            Status</h4>
                        <p id="p-status" style="font-weight: bold;"></p>

                        {{-- Contact info — only visible if the listing is "in progress" AND viewer is involved. --}}
                        {{-- For simplicity in this view, contact is shown only on the request side (myrequests + owner's requests page). --}}
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Request to Adopt Modal ───────────────────────────────── --}}
        <div id="request-modal"
            style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; padding:20px;">
            <div style="background:white; padding:30px; border-radius:14px; width:100%; max-width:480px;">
                <h3 style="margin-bottom:8px; color:#ed5528;">Request to Adopt</h3>
                <p style="color:#666; font-size:0.9rem; margin-bottom:20px;">
                    Tell the owner why you'd like to adopt this pet. They'll review your request.
                </p>
                <form id="request-form" method="POST" action="">
                    @csrf
                    <label style="display:block; margin-bottom:6px; font-weight:600;">Message to the owner</label>
                    <textarea name="message" rows="5" required maxlength="1000"
                        placeholder="Hi! I'd love to adopt your pet because..."
                        style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; font-family:inherit; resize:vertical; margin-bottom:18px;"></textarea>

                    <div style="display:flex; gap:10px; justify-content:flex-end;">
                        <button type="button" onclick="closeRequestModal()"
                            style="padding:10px 22px; background:white; border:1px solid #ccc; border-radius:8px; cursor:pointer;">
                            Cancel
                        </button>
                        <button type="submit"
                            style="padding:10px 22px; background:#ed5528; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">
                            Send Request
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── Delete Confirm Modal (owner) ─────────────────────────── --}}
        <div id="delete-modal"
            style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; padding:20px;">
            <div
                style="background:white; padding:30px; border-radius:14px; width:100%; max-width:420px; text-align:center;">
                <div style="font-size:40px; color:#dc3545; margin-bottom:10px;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 style="margin-bottom:10px;">Delete this listing?</h3>
                <p style="color:#666; margin-bottom:20px;">This cannot be undone. All pending requests will be removed.</p>
                <div style="display:flex; gap:10px; justify-content:center;">
                    <button type="button" onclick="closeDeleteModal()"
                        style="padding:10px 22px; background:white; border:1px solid #ccc; border-radius:8px; cursor:pointer;">
                        Cancel
                    </button>
                    <form id="delete-form" method="POST" style="display:inline;">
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
            // ── Filtering ────────────────────────────────────────────
            function applyFilters() {
                const search = document.getElementById('filter-search').value.toLowerCase().trim();
                const types = Array.from(document.querySelectorAll('.filter-type:checked')).map(c => c.value);
                const sexes = Array.from(document.querySelectorAll('.filter-sex:checked')).map(c => c.value);

                document.querySelectorAll('.pet-card').forEach(card => {
                    const name = (card.dataset.name || '').toLowerCase();
                    const type = (card.dataset.type || '').toLowerCase();
                    const sex = (card.dataset.sex || '').toLowerCase();

                    const matchSearch = !search || name.includes(search);
                    const matchType = types.length === 0 || types.includes(type);
                    const matchSex = sexes.length === 0 || sexes.includes(sex);

                    card.style.display = (matchSearch && matchType && matchSex) ? '' : 'none';
                });
            }
            document.getElementById('filter-search').addEventListener('input', applyFilters);
            document.querySelectorAll('.filter-type, .filter-sex').forEach(c => c.addEventListener('change', applyFilters));

            // ── Detail panel ─────────────────────────────────────────
            const detailPanel = document.getElementById('pet-detail-page');
            const mainArea = document.getElementById('adoption-main');
            const callout = document.querySelector('.adoption-callout');

            function openDetails(card) {
                document.getElementById('p-name').textContent = card.dataset.name || 'Unnamed';
                document.getElementById('p-meet-name').textContent = card.dataset.name || 'this pet';
                document.getElementById('p-sub-details').textContent =
                    (card.dataset.age || '') + ' • ' +
                    (card.dataset.sex ? card.dataset.sex.charAt(0).toUpperCase() + card.dataset.sex.slice(1) : '') + ' • ' +
                    (card.dataset.type ? card.dataset.type.charAt(0).toUpperCase() + card.dataset.type.slice(1) : '');
                document.getElementById('p-main-img').src = card.dataset.image || '';
                document.getElementById('p-owner').textContent = card.dataset.ownerName || '—';
                document.getElementById('p-owner-kind').textContent = card.dataset.ownerKind || '';
                document.getElementById('p-type').textContent = card.dataset.type ? card.dataset.type.charAt(0).toUpperCase() +
                    card.dataset.type.slice(1) : '—';
                document.getElementById('p-breed').textContent = card.dataset.breed || '—';
                document.getElementById('p-sex').textContent = card.dataset.sex ? card.dataset.sex.charAt(0).toUpperCase() +
                    card.dataset.sex.slice(1) : '—';
                document.getElementById('p-age').textContent = card.dataset.age || '—';
                document.getElementById('p-status').textContent = (card.dataset.status || '').replace(/_/g, ' ');
                document.getElementById('p-full-desc').textContent = card.dataset.description || 'No description provided.';

                // Action buttons (request / delete / mark adopted)
                const actions = document.getElementById('p-actions');
                actions.innerHTML = '';

                const isOwner = card.dataset.isOwner === '1';
                const alreadyRequested = card.dataset.alreadyRequested === '1';
                const status = card.dataset.status;

                if (!isOwner && card.dataset.requestUrl) {
                    actions.innerHTML = `
                    <button type="button" onclick="openRequestModal('${card.dataset.requestUrl}')"
                        style="background-color:#ed5528; color:white; border:none; padding:12px 30px; border-radius:10px; cursor:pointer; font-weight:bold; font-size:1rem;">
                        Adopt Me
                    </button>`;
                } else if (!isOwner && alreadyRequested) {
                    actions.innerHTML = `
                    <button type="button" disabled
                        style="background-color:#aaa; color:white; border:none; padding:12px 30px; border-radius:10px; cursor:not-allowed; font-weight:bold; font-size:1rem;">
                        Request Pending
                    </button>`;
                } else if (!isOwner && status === 'adoption_in_progress') {
                    actions.innerHTML = `
                    <button type="button" disabled
                        style="background-color:#aaa; color:white; border:none; padding:12px 30px; border-radius:10px; cursor:not-allowed; font-weight:bold; font-size:1rem;">
                        Adoption in Progress
                    </button>`;
                }

                if (isOwner && card.dataset.markAdoptedUrl) {
                    const f = document.createElement('form');
                    f.method = 'POST';
                    f.action = card.dataset.markAdoptedUrl;
                    f.style.display = 'inline';
                    f.innerHTML = '@csrf' +
                        '<button type="submit" style="background-color:#28a745; color:white; border:none; padding:12px 22px; border-radius:10px; cursor:pointer; font-weight:bold;">Mark as Adopted</button>';
                    actions.appendChild(f);
                }
                if (isOwner && card.dataset.deleteUrl) {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.style.cssText =
                        'background-color:#dc3545; color:white; border:none; padding:12px 22px; border-radius:10px; cursor:pointer; font-weight:bold;';
                    b.textContent = 'Delete Listing';
                    b.onclick = () => openDeleteModal(card.dataset.deleteUrl);
                    actions.appendChild(b);
                }

                if (callout) callout.style.display = 'none';
                if (mainArea) mainArea.style.display = 'none';
                detailPanel.style.display = 'block';
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function closeDetails() {
                detailPanel.style.display = 'none';
                if (callout) callout.style.display = '';
                if (mainArea) mainArea.style.display = '';
            }

            document.querySelectorAll('.view-btn').forEach(btn => {
                btn.addEventListener('click', () => openDetails(btn.closest('.pet-card')));
            });

            // ── Request modal ────────────────────────────────────────
            const requestModal = document.getElementById('request-modal');
            const requestForm = document.getElementById('request-form');

            function openRequestModal(actionUrl) {
                requestForm.action = actionUrl;
                requestForm.querySelector('textarea').value = '';
                requestModal.style.display = 'flex';
            }

            function closeRequestModal() {
                requestModal.style.display = 'none';
            }
            requestModal.addEventListener('click', e => {
                if (e.target === requestModal) closeRequestModal();
            });

            // ── Delete modal ─────────────────────────────────────────
            const deleteModal = document.getElementById('delete-modal');
            const deleteForm = document.getElementById('delete-form');

            function openDeleteModal(actionUrl) {
                deleteForm.action = actionUrl;
                deleteModal.style.display = 'flex';
            }

            function closeDeleteModal() {
                deleteModal.style.display = 'none';
            }
            deleteModal.addEventListener('click', e => {
                if (e.target === deleteModal) closeDeleteModal();
            });

            // Escape closes overlays
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    if (requestModal.style.display === 'flex') closeRequestModal();
                    if (deleteModal.style.display === 'flex') closeDeleteModal();
                    if (detailPanel.style.display === 'block') closeDetails();
                }
            });
        </script>
        @include('partials.chatbot')
    </body>

    </html>
