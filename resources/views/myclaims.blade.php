<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anis — My Rescues</title>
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

    <div class="main-container">
        @include('partials.profile-sidebar', ['active' => 'rescues'])

        <main class="claims-content">
            <div class="content-header">
                <h1>My Rescues</h1>
                <p>Animals you've claimed to rescue. Upload proof within 2 hours of claiming.</p>
            </div>

            @if (session('success'))
                <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:8px; margin-top:20px;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background:#f8d7da; color:#721c24; padding:12px 20px; border-radius:8px; margin-top:20px;">
                    @foreach ($errors->all() as $error)
                        <p style="margin:0"> {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if ($claims->isEmpty())
                <div class="empty-claims">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    <p>You haven't claimed any rescues yet.</p>
                    <p><a href="{{ route('report') }}">Browse stray reports</a> to find animals that need help.</p>
                </div>
            @else
                <div class="claims-grid">
                    @foreach ($claims as $claim)
                        @php
                            $report = $claim->strayReport;
                            $imgUrl =
                                $report && $report->image
                                    ? asset('storage/' . $report->image)
                                    : asset('images/reportingPics/strayCat.jpg');

                            // Status display logic
                            $statusClass = 'pending';
                            $statusLabel = 'Awaiting Proof';
                            if ($claim->status === 'approved') {
                                $statusClass = 'approved';
                                $statusLabel = '✓ Approved';
                            } elseif ($claim->status === 'rejected') {
                                $statusClass = 'rejected';
                                $statusLabel = '✗ Rejected';
                            } elseif ($claim->hasProof()) {
                                $statusClass = 'uploaded';
                                $statusLabel = 'Awaiting Admin Review';
                            }
                        @endphp

                        <div class="claim-card">
                            <img class="claim-card-img" src="{{ $imgUrl }}" alt="rescue">

                            <div class="claim-card-body">
                                <div class="claim-card-title">
                                    {{ $report ? $report->title : 'Report deleted' }}
                                </div>
                                <div class="claim-card-meta">
                                    @if ($report)
                                        <i class="fa-solid fa-location-dot"></i> {{ $report->governorate }}
                                        &nbsp; · &nbsp;
                                        <i class="fa-regular fa-calendar"></i> claimed
                                        {{ $claim->created_at->diffForHumans() }}
                                    @endif
                                </div>

                                <span class="claim-status claim-status-{{ $statusClass }}">{{ $statusLabel }}</span>

                                {{-- Countdown for pending claims without proof --}}
                                @if ($claim->status === 'pending' && !$claim->hasProof() && $claim->deadline)
                                    <div class="countdown" data-deadline="{{ $claim->deadline->toIso8601String() }}">
                                        <div class="countdown-label">Time remaining to upload proof</div>
                                        <div class="countdown-time">--:--:--</div>
                                    </div>
                                @endif

                                {{-- Actions for pending claims --}}
                                @if ($claim->status === 'pending')
                                    <div class="claim-card-actions">
                                        @if (!$claim->hasProof())
                                            <button class="btn-upload-proof"
                                                onclick="openUploadModal({{ $claim->id }})">
                                                <i class="fa-solid fa-upload"></i> Upload Proof
                                            </button>
                                        @endif
                                        <button class="btn-cancel-claim"
                                            onclick="askCancel('{{ route('claims.destroy', $claim) }}')">
                                            <i class="fa-solid fa-xmark"></i> Cancel
                                        </button>
                                    </div>
                                @endif

                                {{-- Show proof image if uploaded --}}
                                @if ($claim->hasProof())
                                    <div style="margin-top:12px;">
                                        <p style="font-size:0.8rem; color:#666; margin-bottom:6px;">Your proof:</p>
                                        <img src="{{ asset('storage/' . $claim->proof_image) }}"
                                            style="width:100%; max-height:140px; object-fit:cover; border-radius:8px;"
                                            alt="proof">
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Hidden upload form for this claim --}}
                        <form id="uploadForm-{{ $claim->id }}" method="POST"
                            action="{{ route('claims.proof', $claim) }}" enctype="multipart/form-data"
                            style="display:none;">
                            @csrf
                            <input type="file" name="proof_image" accept="image/*" class="proof-file-input">
                            <textarea name="message" class="proof-message"></textarea>
                        </form>
                    @endforeach
                </div>
            @endif
        </main>
    </div>

    {{-- ── Upload Proof Modal ── --}}
    <div id="uploadModal"
        style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
        <div style="background:white; padding:30px; border-radius:14px; width:90%; max-width:480px;">
            <h3 style="margin-bottom:8px;">Upload Rescue Proof</h3>
            <p style="color:#666; font-size:0.85rem; margin-bottom:20px;">
                Upload a clear photo showing the animal has been rescued.
            </p>

            <label for="proofFile" style="display:block; margin-bottom:8px; font-size:0.9rem; font-weight:600;">Proof
                image (required)</label>
            <input type="file" id="proofFile" accept="image/*" required
                style="width:100%; padding:8px; border:1px solid #ddd; border-radius:8px; margin-bottom:16px;">

            <label for="proofMessage"
                style="display:block; margin-bottom:8px; font-size:0.9rem; font-weight:600;">Message to admin
                (optional)</label>
            <textarea id="proofMessage" rows="3" placeholder="Where is the animal now? Any details for the admin..."
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; font-family:inherit; resize:vertical; margin-bottom:20px;"></textarea>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeUploadModal()"
                    style="padding:10px 20px; background:white; border:1px solid #ccc; border-radius:8px; cursor:pointer;">
                    Cancel
                </button>
                <button type="button" onclick="submitUpload()"
                    style="padding:10px 20px; background:var(--main-color); color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600;">
                    Submit Proof
                </button>
            </div>
        </div>
    </div>

    {{-- ── Cancel Confirmation Modal ── --}}
    <div id="cancelModal"
        style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
        <div
            style="background:white; padding:30px; border-radius:14px; width:90%; max-width:400px; text-align:center;">
            <div style="font-size:40px; color:#dc3545; margin-bottom:10px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 style="margin-bottom:10px;">Cancel this rescue claim?</h3>
            <p style="color:#666; margin-bottom:20px;">
                This cannot be undone. The report will be available for others to claim.
            </p>
            <div style="display:flex; gap:10px; justify-content:center;">
                <button type="button" onclick="closeCancelModal()"
                    style="padding:10px 22px; background:white; border:1px solid #ccc; border-radius:8px; cursor:pointer;">
                    No, keep it
                </button>
                <form id="cancelForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="padding:10px 22px; background:#dc3545; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:500;">
                        Yes, cancel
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
        // ── Live countdown for each pending claim ──────────────
        function tick() {
            document.querySelectorAll(".countdown").forEach(el => {
                const deadline = new Date(el.dataset.deadline).getTime();
                const now = Date.now();
                const diff = deadline - now;
                const timeEl = el.querySelector(".countdown-time");

                if (diff <= 0) {
                    el.classList.add("expired");
                    timeEl.textContent = "Expired";
                    return;
                }

                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff / (1000 * 60)) % 60);
                const seconds = Math.floor((diff / 1000) % 60);

                timeEl.textContent =
                    String(hours).padStart(2, '0') + 'h ' +
                    String(minutes).padStart(2, '0') + 'm ' +
                    String(seconds).padStart(2, '0') + 's';
            });
        }
        tick();
        setInterval(tick, 1000);

        // ── Upload proof modal ─────────────────────────────────
        let activeUploadClaimId = null;

        function openUploadModal(claimId) {
            activeUploadClaimId = claimId;
            document.getElementById('proofFile').value = '';
            document.getElementById('proofMessage').value = '';
            document.getElementById('uploadModal').style.display = 'flex';
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').style.display = 'none';
            activeUploadClaimId = null;
        }

        function submitUpload() {
            if (!activeUploadClaimId) return;

            const file = document.getElementById('proofFile').files[0];
            if (!file) {
                alert('Please choose a proof image first.');
                return;
            }

            const form = document.getElementById('uploadForm-' + activeUploadClaimId);
            const fileIn = form.querySelector('.proof-file-input');
            const msgIn = form.querySelector('.proof-message');

            // Move file into the form's input via DataTransfer
            const dt = new DataTransfer();
            dt.items.add(file);
            fileIn.files = dt.files;

            msgIn.value = document.getElementById('proofMessage').value;

            form.submit();
        }

        // ── Cancel modal ───────────────────────────────────────
        function askCancel(url) {
            document.getElementById('cancelForm').action = url;
            document.getElementById('cancelModal').style.display = 'flex';
        }

        function closeCancelModal() {
            document.getElementById('cancelModal').style.display = 'none';
        }

        // Close modals on background click
        ['uploadModal', 'cancelModal'].forEach(id => {
            document.getElementById(id).addEventListener('click', function(e) {
                if (e.target === this) this.style.display = 'none';
            });
        });
    </script>
    @include('partials.chatbot')
</body>

</html>
