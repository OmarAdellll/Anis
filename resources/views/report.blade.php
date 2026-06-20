<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anis — Report</title>
    <link rel="stylesheet" href="{{ asset('css/report.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Visual pulse for reports linked from "Find My Pet" matches */
        @keyframes highlightPulse {

            0%,
            100% {
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                transform: scale(1);
            }

            50% {
                box-shadow: 0 0 0 5px #ff784f, 0 6px 24px rgba(255, 120, 79, 0.5);
                transform: scale(1.02);
            }
        }

        .post.highlight-flash {
            animation: highlightPulse 1.4s ease-in-out 2;
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('home') }}" class="logo_name" style="text-decoration:none; color:inherit; cursor:pointer;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="nav_logo">
            <span>Anis</span>
        </a>

        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a class="home_nav" href="{{ route('report') }}">Report</a></li>
            <li><a href="{{ route('findpet') }}">Find My Pet</a></li>
            <li><a href="{{ route('adopt') }}">Adoption center</a></li>
            <li><a href="{{ route('learn') }}">Learn more</a></li>
        </ul>

        <div class="auth-buttons">
            @if (Auth::guard('web')->check() || Auth::guard('shelter')->check())
                @include('partials.notification-bell')
                @php
                    $navUser = Auth::guard('shelter')->check() ? Auth::guard('shelter')->user() : Auth::user();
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
    <div class="page-content">

        @if (session('success'))
            <div
                style="max-width:1000px; margin:20px auto 0; padding:12px 20px; background:#d4edda; color:#155724; border-radius:8px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                style="max-width:1000px; margin:20px auto 0; padding:12px 20px; background:#f8d7da; color:#721c24; border-radius:8px;">
                @foreach ($errors->all() as $error)
                    <p style="margin:0"> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (!empty($mineMode) && $mineMode)
            <div
                style="max-width:1000px; margin:20px auto 0; padding:14px 20px; background:#fff3e6; color:#7a3b1d; border:1px solid #ffd2b3; border-radius:8px; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                <span>
                    <i class="fa-solid fa-filter" style="margin-right:6px;"></i>
                    Showing <strong>your reports</strong> only.
                </span>
                <a href="{{ route('report') }}" style="color:#ff784f; font-weight:600; text-decoration:none;">
                    ← Show all reports
                </a>
            </div>
        @endif


        <div class="top-bar">
            <div class="filter-bar">
                <select id="filter-gov">
                    <option value="" selected>All Governorates</option>
                    @foreach (['Cairo', 'Giza', 'Alexandria', 'Port Said', 'Suez', 'Ismailia', 'Dakahlia', 'Damietta', 'El Beheira', 'El Gharbeia', 'Kafr El-Sheikh', 'Menofia', 'Qalyubia', 'Sharqia', 'Asyut', 'Aswan', 'Beni Suef', 'Fayoum', 'Luxor', 'Minya', 'Qena', 'Sohag', 'Matrouh', 'New valley', 'North Sinai', 'Red sea', 'South Sinai'] as $gov)
                        <option value="{{ $gov }}">{{ $gov }}</option>
                    @endforeach
                </select>

                <select id="filter-species">
                    <option value="" selected>All Species</option>
                    <option value="dog">Dog</option>
                    <option value="cat">Cat</option>
                    <option value="other">Other</option>
                </select>

                <select id="filter-condition">
                    <option value="" selected>All Conditions</option>
                    <option value="Sick">Sick</option>
                    <option value="Injured">Injured</option>
                    <option value="Lost">Lost</option>
                    <option value="Aggressive">Aggressive</option>
                    <option value="Normal">Normal</option>
                    <option value="Hydrophobic">Hydrophobic</option>
                </select>

                <select id="filter-distance">
                    <option value="" selected>Any Distance</option>
                    <option value="1">Within 1 km</option>
                    <option value="5">Within 5 km</option>
                    <option value="10">Within 10 km</option>
                    <option value="25">Within 25 km</option>
                    <option value="50">Within 50 km</option>
                </select>

                <button class="search-btn" id="search-btn" title="Apply filters">
                    <i class="fa fa-search"></i>
                </button>
            </div>

            <div class="add">
                <a href="{{ route('report.add') }}"><button>+ Add report</button></a>
            </div>
        </div>

        <div class="report_posts">
            @forelse($reports as $report)
                @php
                    $webId = Auth::guard('web')->id();
                    $shelterId = Auth::guard('shelter')->id();

                    $isOwner =
                        ($webId && $report->user_id === $webId) || ($shelterId && $report->shelter_id === $shelterId);

                    $imgUrl = $report->image
                        ? asset('storage/' . $report->image)
                        : asset('images/reportingPics/strayCat.jpg');
                @endphp

                <div class="post" data-id="{{ $report->id }}" data-governorate="{{ $report->governorate }}"
                    data-species="{{ $report->animal_type }}" data-condition="{{ $report->condition }}"
                    data-description="{{ $report->description }}" data-type="{{ $report->type }}"
                    data-location="{{ $report->location }}" data-date="{{ $report->created_at->format('d M Y') }}"
                    data-image="{{ $imgUrl }}" data-lat="{{ $report->latitude }}"
                    data-lng="{{ $report->longitude }}" data-owner="{{ $isOwner ? '1' : '0' }}"
                    @if ($isOwner) data-delete-url="{{ route('report.destroy', $report) }}" @endif
                    @if (!$isOwner && !in_array($report->status, ['resolved', 'closed']) && !$report->viewerHasActiveClaim) data-rescue-url="{{ route('rescue.store', $report) }}" @endif
                    data-already-claimed="{{ $report->viewerHasActiveClaim ? '1' : '0' }}">
                    @if ($isOwner)
                        <button class="card-delete-btn" title="Delete report"
                            onclick="askDelete(event, '{{ route('report.destroy', $report) }}', '{{ addslashes($report->title) }}')">
                            <i class="fa fa-trash"></i>
                        </button>
                    @endif

                    <img src="{{ $imgUrl }}" alt="{{ $report->animal_type }}" class="report-img">
                    <span class="tag">{{ ucfirst($report->animal_type) }}</span>
                    <div class="details">
                        <p><strong>Type:</strong> {{ ucfirst($report->type) }}</p>
                        <p><strong>Location:</strong> {{ $report->governorate ?? '—' }}</p>
                        <p><strong>Condition:</strong> {{ $report->condition ?? '—' }}</p>
                        <p><strong>Date:</strong> {{ $report->created_at->format('d M Y') }}</p>

                        {{-- Distance tag (filled by JS once user shares location) --}}
                        @if ($report->latitude && $report->longitude)
                            <span class="distance-tag" data-distance-tag="1">📍 calculating...</span>
                        @else
                            <span class="distance-tag no-location">📍 no location</span>
                        @endif

                        <button class="view-btn">View Details</button>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align:center; padding:40px; color:#666;">
                    <i class="fa-solid fa-circle-info" style="font-size:40px; color:#ff784f; margin-bottom:10px;"></i>
                    @if (!empty($mineMode) && $mineMode)
                        <p>You haven't submitted any reports yet.
                            <a href="{{ route('report.add') }}" style="color:#ff784f; font-weight:bold;">Create your
                                first report</a>
                            or <a href="{{ route('report') }}" style="color:#ff784f; font-weight:bold;">browse all
                                reports</a>.
                        </p>
                    @else
                        <p>No reports yet. <a href="{{ route('report.add') }}"
                                style="color:#ff784f; font-weight:bold;">Be the first to report!</a></p>
                    @endif
                </div>
            @endforelse
        </div>
    </div>

    {{-- ── Details Popup ── --}}
    <div class="popup" id="popup">
        <div class="popup-content">
            <span class="close-btn">&times;</span>
            <div class="popup-body">
                <div class="popup-img">
                    <img id="popupImage" src="" alt="" style="cursor:zoom-in;">
                </div>
                <div class="popup-details">
                    <p><strong>Type:</strong> <span id="popupType"></span></p>
                    <p><strong>Animal:</strong> <span id="popupAnimal"></span></p>
                    <p><strong>Governorate:</strong> <span id="popupGov"></span></p>
                    <p><strong>Location:</strong> <span id="popupLocation"></span></p>
                    <p><strong>Condition:</strong> <span id="popupCondition"></span></p>
                    <p><strong>Date:</strong> <span id="popupDate"></span></p>
                    <p class="desc">
                        <strong>Description:</strong>
                        <span id="popupDescription"></span>
                    </p>
                    <div class="popup-buttons">
                        <a id="popupMapBtn" href="#" target="_blank" rel="noopener" class="location-btn"
                            style="display:none; text-decoration:none;">
                            <i class="fa-solid fa-map-location-dot"></i> View on Map
                        </a>
                        <button type="button" id="rescueBtn" class="rescue-btn" onclick="askRescue()">
                            <i class="fa-solid fa-hand-holding-heart"></i> Rescue Now
                        </button>
                        <button id="popupDeleteBtn" class="location-btn" style="display:none; background:#dc3545;"
                            onclick="askDeleteFromPopup()">
                            <i class="fa fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Delete Confirmation Popup ── --}}
    <div class="popup" id="confirmDeletePopup">
        <div class="popup-content" style="max-width:420px; text-align:center; padding:30px;">
            <div style="font-size:40px; color:#dc3545; margin-bottom:10px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 style="margin-bottom:10px;">Delete Report?</h3>
            <p style="color:#666; margin-bottom:20px;">
                Are you sure you want to delete <strong id="deleteTargetName"></strong>?
                This cannot be undone.
            </p>
            <div style="display:flex; gap:10px; justify-content:center;">
                <button type="button" onclick="cancelDelete()"
                    style="padding:10px 22px; border:1px solid #ccc; background:white; border-radius:8px; cursor:pointer;">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="padding:10px 22px; background:#dc3545; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:500;">
                        Yes, Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Rescue Confirmation Popup ── --}}
    <div class="popup" id="confirmRescuePopup">
        <div class="popup-content" style="max-width:420px; text-align:center; padding:30px;">
            <div style="font-size:40px; color:#ff784f; margin-bottom:10px;">
                <i class="fa-solid fa-hand-holding-heart"></i>
            </div>
            <h3 style="margin-bottom:10px;">Rescue this animal?</h3>
            <p style="color:#666; margin-bottom:20px;">
                By confirming, you commit to rescuing this animal. You'll have <strong>2 hours</strong>
                to upload a proof photo. Are you sure you want to proceed?
            </p>
            <div style="display:flex; gap:10px; justify-content:center;">
                <button type="button" onclick="cancelRescue()"
                    style="padding:10px 22px; border:1px solid #ccc; background:white; border-radius:8px; cursor:pointer;">
                    Cancel
                </button>
                <form id="rescueConfirmForm" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit"
                        style="padding:10px 22px; background:#ff784f; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:500;">
                        Yes, Rescue Now
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Image Lightbox ── --}}
    <div class="image-lightbox" id="imageLightbox" onclick="closeLightbox()">
        <button class="image-lightbox-close" onclick="closeLightbox()" type="button">&times;</button>
        <img id="lightboxImg" src="" alt="">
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
        // ============================================================
        // Geolocation + Haversine distance
        // ============================================================
        let userLat = null;
        let userLng = null;

        function haversineKm(lat1, lon1, lat2, lon2) {
            const R = 6371; // Earth radius in km
            const toRad = d => d * Math.PI / 180;
            const dLat = toRad(lat2 - lat1);
            const dLon = toRad(lon2 - lon1);
            const a = Math.sin(dLat / 2) ** 2 +
                Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
                Math.sin(dLon / 2) ** 2;
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        function updateAllDistanceTags() {
            document.querySelectorAll(".post").forEach(post => {
                const tag = post.querySelector("[data-distance-tag]");
                if (!tag) return; // no-location tag, skip

                const lat = parseFloat(post.dataset.lat);
                const lng = parseFloat(post.dataset.lng);
                if (isNaN(lat) || isNaN(lng)) return;

                if (userLat === null || userLng === null) {
                    tag.textContent = "📍 share location to see distance";
                    return;
                }

                const km = haversineKm(userLat, userLng, lat, lng);
                tag.dataset.km = km;
                tag.textContent = km < 1 ?
                    `📍 ${(km * 1000).toFixed(0)} m away` :
                    `📍 ${km.toFixed(1)} km away`;
            });
        }

        // Ask for user location on page load (browser will prompt once)
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                pos => {
                    userLat = pos.coords.latitude;
                    userLng = pos.coords.longitude;
                    updateAllDistanceTags();
                },
                err => {
                    document.querySelectorAll("[data-distance-tag]").forEach(t => {
                        t.textContent = "📍 enable location for distance";
                    });
                }, {
                    enableHighAccuracy: false,
                    timeout: 8000
                }
            );
        }

        // Initial call so "calculating…" doesn't sit forever if geolocation hangs
        updateAllDistanceTags();

        // ============================================================
        // Filter logic (Governorate / Species / Condition / Distance)
        // ============================================================
        document.getElementById("search-btn").addEventListener("click", () => {
            const selectedGov = document.getElementById("filter-gov").value;
            const selectedSpecies = document.getElementById("filter-species").value;
            const selectedCondition = document.getElementById("filter-condition").value;
            const selectedDistance = parseFloat(document.getElementById("filter-distance").value);

            const posts = document.querySelectorAll(".post");
            posts.forEach(post => {
                const gov = post.dataset.governorate || "";
                const species = post.dataset.species || "";
                const conditionStr = post.dataset.condition || "";
                const lat = parseFloat(post.dataset.lat);
                const lng = parseFloat(post.dataset.lng);

                // Each filter passes if (no selection) OR (matches)
                const govMatch = !selectedGov || gov === selectedGov;
                const speciesMatch = !selectedSpecies || species === selectedSpecies;
                const conditionMatch = !selectedCondition || conditionStr.split(',').includes(
                    selectedCondition);

                let distanceMatch = true;
                if (!isNaN(selectedDistance)) {
                    // User picked a distance limit → need user location AND report location
                    if (userLat === null || userLng === null) {
                        distanceMatch = false; // can't filter — hide all distance-filtered cards
                    } else if (isNaN(lat) || isNaN(lng)) {
                        distanceMatch = false; // report has no coords
                    } else {
                        distanceMatch = haversineKm(userLat, userLng, lat, lng) <= selectedDistance;
                    }
                }

                post.style.display = (govMatch && speciesMatch && conditionMatch && distanceMatch) ?
                    "block" : "none";
            });
        });

        // ============================================================
        // Image lightbox
        // ============================================================
        const lightbox = document.getElementById("imageLightbox");
        const lightboxImg = document.getElementById("lightboxImg");

        function openLightbox(src) {
            lightboxImg.src = src;
            lightbox.style.display = "flex";
        }

        function closeLightbox() {
            lightbox.style.display = "none";
        }

        // Click any card image to open lightbox
        document.querySelectorAll(".report-img").forEach(img => {
            img.addEventListener("click", e => {
                e.stopPropagation();
                openLightbox(img.src);
            });
        });

        // Click the popup image to open lightbox too
        document.getElementById("popupImage").addEventListener("click", function() {
            if (this.src) openLightbox(this.src);
        });

        // ============================================================
        // Details popup
        // ============================================================
        const popup = document.getElementById("popup");
        const closeBtn = document.querySelector("#popup .close-btn");
        const popupImage = document.getElementById("popupImage");
        const popupType = document.getElementById("popupType");
        const popupAnimal = document.getElementById("popupAnimal");
        const popupGov = document.getElementById("popupGov");
        const popupLocation = document.getElementById("popupLocation");
        const popupCondition = document.getElementById("popupCondition");
        const popupDate = document.getElementById("popupDate");
        const popupDescription = document.getElementById("popupDescription");
        const popupDeleteBtn = document.getElementById("popupDeleteBtn");
        const popupMapBtn = document.getElementById("popupMapBtn");

        const rescueBtn = document.getElementById("rescueBtn");
        const confirmRescuePopup = document.getElementById("confirmRescuePopup");
        const rescueConfirmForm = document.getElementById("rescueConfirmForm");
        let activeRescueUrl = null;

        let activePostDeleteUrl = null;
        let activePostTitle = null;

        document.querySelectorAll(".view-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                const post = btn.closest(".post");
                popupImage.src = post.dataset.image;
                popupType.textContent = post.dataset.type || "—";
                popupAnimal.textContent = post.dataset.species || "—";
                popupGov.textContent = post.dataset.governorate || "—";
                popupLocation.textContent = post.dataset.location || "—";
                popupCondition.textContent = post.dataset.condition || "—";
                popupDate.textContent = post.dataset.date || "—";
                popupDescription.textContent = post.dataset.description || "No description provided";

                // View on Map button
                if (post.dataset.lat && post.dataset.lng) {
                    popupMapBtn.href =
                        `https://www.google.com/maps/search/?api=1&query=${post.dataset.lat},${post.dataset.lng}`;
                    popupMapBtn.style.display = "inline-flex";
                } else {
                    popupMapBtn.style.display = "none";
                }

                // Delete button (owner only)
                if (post.dataset.owner === "1" && post.dataset.deleteUrl) {
                    popupDeleteBtn.style.display = "inline-block";
                    activePostDeleteUrl = post.dataset.deleteUrl;
                    activePostTitle = post.querySelector("img").alt + " report";
                } else {
                    popupDeleteBtn.style.display = "none";
                    activePostDeleteUrl = null;
                }

                // Rescue button
                const alreadyClaimed = post.dataset.alreadyClaimed === "1";
                if (post.dataset.rescueUrl) {
                    activeRescueUrl = post.dataset.rescueUrl;
                    rescueBtn.style.display = "inline-block";
                    rescueBtn.disabled = false;
                    rescueBtn.innerHTML = '<i class="fa-solid fa-hand-holding-heart"></i> Rescue Now';
                    rescueBtn.style.opacity = "1";
                    rescueBtn.style.cursor = "pointer";
                } else if (alreadyClaimed) {
                    activeRescueUrl = null;
                    rescueBtn.style.display = "inline-block";
                    rescueBtn.disabled = true;
                    rescueBtn.innerHTML = '<i class="fa-solid fa-check"></i> Already claimed';
                    rescueBtn.style.opacity = "0.7";
                    rescueBtn.style.cursor = "not-allowed";
                } else {
                    activeRescueUrl = null;
                    rescueBtn.style.display = "none";
                }

                popup.style.display = "flex";
            });
        });

        closeBtn.addEventListener("click", () => {
            popup.style.display = "none";
        });

        window.addEventListener("click", e => {
            if (e.target === popup) popup.style.display = "none";
        });

        // ============================================================
        // Delete confirmation
        // ============================================================
        const confirmDeletePopup = document.getElementById("confirmDeletePopup");
        const deleteForm = document.getElementById("deleteForm");
        const deleteTargetName = document.getElementById("deleteTargetName");

        function askDelete(event, url, title) {
            event.stopPropagation();
            deleteForm.action = url;
            deleteTargetName.textContent = title || "this report";
            confirmDeletePopup.style.display = "flex";
        }

        function askDeleteFromPopup() {
            if (!activePostDeleteUrl) return;
            popup.style.display = "none";
            deleteForm.action = activePostDeleteUrl;
            deleteTargetName.textContent = activePostTitle || "this report";
            confirmDeletePopup.style.display = "flex";
        }

        function cancelDelete() {
            confirmDeletePopup.style.display = "none";
        }
        window.addEventListener("click", e => {
            if (e.target === confirmDeletePopup) confirmDeletePopup.style.display = "none";
        });

        // ============================================================
        // Rescue confirmation
        // ============================================================
        function askRescue() {
            if (!activeRescueUrl) return;
            popup.style.display = "none";
            rescueConfirmForm.action = activeRescueUrl;
            confirmRescuePopup.style.display = "flex";
        }

        function cancelRescue() {
            confirmRescuePopup.style.display = "none";
        }
        window.addEventListener("click", e => {
            if (e.target === confirmRescuePopup) confirmRescuePopup.style.display = "none";
        });

        // Close lightbox with ESC
        document.addEventListener("keydown", e => {
            if (e.key === "Escape") {
                if (lightbox.style.display === "flex") closeLightbox();
            }
        });



        // ============================================================
        // Auto-open a specific report when linked from "Find My Pet"
        // URL format: /report?highlight=42
        // ============================================================
        (function autoOpenLinkedReport() {
            const params = new URLSearchParams(window.location.search);
            const highlightId = params.get('highlight');
            if (!highlightId) return;

            // Clean the URL so reloading doesn't re-trigger the auto-open
            history.replaceState(null, '', window.location.pathname);

            const post = document.querySelector(`.post[data-id="${highlightId}"]`);

            if (!post) {
                // Report was deleted or resolved between the match and the click
                showLinkedReportFlash(
                    'That pet report is no longer available — it may have already been resolved or removed.');
                return;
            }

            // Smooth scroll to the card, then highlight it, then open the popup
            setTimeout(() => post.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            }), 150);

            post.classList.add('highlight-flash');
            setTimeout(() => post.classList.remove('highlight-flash'), 2800);

            setTimeout(() => {
                const viewBtn = post.querySelector('.view-btn');
                if (viewBtn) viewBtn.click();
            }, 900);
        })();

        function showLinkedReportFlash(msg) {
            const div = document.createElement('div');
            div.style.cssText =
                'max-width:1000px; margin:20px auto 0; padding:12px 20px; background:#fff3cd; color:#856404; border:1px solid #ffeaa7; border-radius:8px; text-align:center;';
            div.textContent = msg;
            const pageContent = document.querySelector('.page-content');
            if (pageContent) {
                pageContent.insertBefore(div, pageContent.firstChild);
                setTimeout(() => div.remove(), 6000);
            }
        }
    </script>
    @include('partials.chatbot')
</body>

</html>
