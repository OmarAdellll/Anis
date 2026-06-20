<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anis — Find My Pet</title>
    <link rel="stylesheet" href="{{ asset('css/pet-match.css') }}">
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
            <li><a class="home_nav" href="{{ route('findpet') }}">Find My Pet</a></li>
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

        @if ($errors->any())
            <div
                style="max-width:1000px; margin:20px auto 0; padding:12px 20px; background:#f8d7da; color:#721c24; border-radius:8px;">
                @foreach ($errors->all() as $error)
                    <p style="margin:0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="findpet-hero">
            <h1><i class="fa-solid fa-paw"></i> Find Your Lost Pet</h1>
            <p>Upload a photo of your lost pet and our AI will search through all open stray reports to find visually
                similar matches. The clearer and more recent the photo, the better the results.</p>
        </div>

        <div class="findpet-upload-card">
            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:600; color:#ed5528; margin-bottom:8px;">
                    What type of pet are you looking for?
                </label>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <label style="cursor:pointer; flex:1; min-width:120px;">
                        <input type="radio" name="searchAnimalType" value="" checked style="display:none;"
                            class="search-type-radio">
                        <span class="search-type-pill">Any</span>
                    </label>
                    <label style="cursor:pointer; flex:1; min-width:120px;">
                        <input type="radio" name="searchAnimalType" value="dog" style="display:none;"
                            class="search-type-radio">
                        <span class="search-type-pill">Dog</span>
                    </label>
                    <label style="cursor:pointer; flex:1; min-width:120px;">
                        <input type="radio" name="searchAnimalType" value="cat" style="display:none;"
                            class="search-type-radio">
                        <span class="search-type-pill">Cat</span>
                    </label>
                    <label style="cursor:pointer; flex:1; min-width:120px;">
                        <input type="radio" name="searchAnimalType" value="other" style="display:none;"
                            class="search-type-radio">
                        <span class="search-type-pill">Other</span>
                    </label>
                </div>
            </div>
            <label class="findpet-dropzone" id="dropzone">
                <input type="file" id="petImageInput" accept="image/*" hidden>
                <div id="dropzoneEmpty">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <p style="margin:14px 0 4px; font-weight:600; color:#ed5528;">Click to upload or drag a photo here
                    </p>
                    <p style="margin:0; color:#888; font-size:13px;">JPG, PNG or WEBP — max 4 MB</p>
                </div>
                <img id="petPreview" class="findpet-preview" alt="Preview">
            </label>

            <button id="findpetSearchBtn" class="findpet-search-btn" disabled>
                <i class="fa-solid fa-magnifying-glass"></i> Find Similar Pets
            </button>
        </div>

        <div id="findpetStatus" class="findpet-status" style="display:none;"></div>
        <div id="findpetError" class="findpet-error" style="display:none;"></div>

        <h2 class="findpet-results-header" id="findpetResultsHeader" style="display:none;"></h2>
        <div class="findpet-results" id="findpetResults"></div>
    </div>

    {{-- Image lightbox --}}
    <div class="findpet-lightbox" id="findpetLightbox" onclick="closeLightbox()">
        <button class="findpet-lightbox-close" type="button">&times;</button>
        <img id="findpetLightboxImg" alt="">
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
        const dropzone = document.getElementById('dropzone');
        const input = document.getElementById('petImageInput');
        const preview = document.getElementById('petPreview');
        const dropzoneEmpty = document.getElementById('dropzoneEmpty');
        const searchBtn = document.getElementById('findpetSearchBtn');
        const statusEl = document.getElementById('findpetStatus');
        const errorBox = document.getElementById('findpetError');
        const resultsHeader = document.getElementById('findpetResultsHeader');
        const resultsEl = document.getElementById('findpetResults');

        input.addEventListener('change', () => {
            if (input.files[0]) handleFile(input.files[0]);
        });

        ['dragenter', 'dragover'].forEach(ev => {
            dropzone.addEventListener(ev, e => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });
        });
        ['dragleave', 'drop'].forEach(ev => {
            dropzone.addEventListener(ev, e => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            });
        });
        dropzone.addEventListener('drop', e => {
            const file = e.dataTransfer.files[0];
            if (file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                handleFile(file);
            }
        });

        function handleFile(file) {
            if (file.size > 4 * 1024 * 1024) {
                showError('Image is too large. Max size is 4 MB.');
                return;
            }
            if (!file.type.startsWith('image/')) {
                showError('Please select an image file.');
                return;
            }
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                dropzoneEmpty.style.display = 'none';
                searchBtn.disabled = false;
                hideError();
            };
            reader.readAsDataURL(file);
        }

        searchBtn.addEventListener('click', async () => {
            const file = input.files[0];
            if (!file) return;

            searchBtn.disabled = true;
            hideError();
            resultsEl.innerHTML = '';
            resultsHeader.style.display = 'none';
            statusEl.style.display = 'block';
            statusEl.innerHTML = '<span class="findpet-spinner"></span>Analyzing image and searching...';

            // Read selected animal type filter
            const selectedType = document.querySelector('input[name="searchAnimalType"]:checked').value;

            const formData = new FormData();
            formData.append('image', file);
            if (selectedType) {
                formData.append('animal_type', selectedType);
            }

            try {
                const res = await fetch('{{ route('findpet.search') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (!res.ok) {
                    const payload = await res.json().catch(() => ({}));
                    throw new Error(payload.error || payload.message || `Server error (${res.status})`);
                }

                renderResults(await res.json());
            } catch (err) {
                console.error(err);
                showError(err.message || 'Something went wrong. Please try again.');
            } finally {
                statusEl.style.display = 'none';
                searchBtn.disabled = false;
            }
        });

        function renderResults(data) {
            const items = data.results || [];
            // (filter_applied is the user's choice; "detected_type" is no longer sent)

            if (!items.length) {
                resultsEl.innerHTML = `
                    <div class="findpet-no-results">
                        <i class="fa-solid fa-circle-info" style="font-size:36px; color:#ff784f; margin-bottom:10px;"></i>
                        <p>${escapeHtml(data.message || 'No similar pets found yet. Try a clearer photo, or check back when more reports are posted.')}</p>
                    </div>
                `;
                resultsHeader.style.display = 'none';
                return;
            }

            const filter = data.filter_applied;
            let headerText = `Top ${items.length} most similar pets — click "View Full Report" to take action`;
            if (filter) {
                headerText =
                    `Top ${items.length} most similar ${filter} report(s) — click "View Full Report" to take action.`;
            }
            resultsHeader.textContent = headerText;
            resultsHeader.style.display = 'block';

            const reportPageUrl = '{{ route('report') }}';

            resultsEl.innerHTML = items.map(r => `
                <div class="findpet-result-card">
                    ${r.image_url ? `<img class="findpet-result-img" src="${escapeAttr(r.image_url)}" alt="${escapeAttr(r.title || 'pet')}" onclick="openLightbox('${escapeAttr(r.image_url)}')">` : ''}
                    <span class="findpet-sim-badge">${r.similarity}% match</span>
                    <div class="findpet-result-body">
                        <h3 class="findpet-result-title">${escapeHtml(r.title || 'Stray Pet')}</h3>
                        <p class="findpet-result-meta"><strong>Animal:</strong> ${escapeHtml(capitalize(r.animal_type))}</p>
                        <p class="findpet-result-meta"><strong>Condition:</strong> ${escapeHtml(r.condition || '—')}</p>
                        <p class="findpet-result-meta"><strong>Location:</strong> ${escapeHtml(r.governorate || '—')}${r.location ? ' — ' + escapeHtml(r.location) : ''}</p>
                        <p class="findpet-result-meta"><strong>Reported by:</strong> ${escapeHtml(r.reporter)}</p>
                        <p class="findpet-result-meta"><strong>Date:</strong> ${escapeHtml(r.date)}</p>
                        <a class="findpet-view-report-btn" href="${reportPageUrl}?highlight=${r.id}">
                            <i class="fa-solid fa-arrow-right"></i> View Full Report
                        </a>
                    </div>
                </div>
            `).join('');
        }

        function showError(msg) {
            errorBox.textContent = msg;
            errorBox.style.display = 'block';
        }

        function hideError() {
            errorBox.style.display = 'none';
        }

        function capitalize(s) {
            return s ? s.charAt(0).toUpperCase() + s.slice(1) : '—';
        }

        function escapeHtml(s) {
            if (s === null || s === undefined) return '';
            return String(s).replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
        }

        function escapeAttr(s) {
            return escapeHtml(s).replaceAll('"', '&quot;').replaceAll("'", "&#039;");
        }

        function openLightbox(src) {
            document.getElementById('findpetLightboxImg').src = src;
            document.getElementById('findpetLightbox').classList.add('open');
        }

        function closeLightbox() {
            document.getElementById('findpetLightbox').classList.remove('open');
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeLightbox();
        });


        // ── Animal type pill styling ─────────────────────────────
        function refreshSearchTypePills() {
            document.querySelectorAll('.search-type-radio').forEach(r => {
                const pill = r.nextElementSibling;
                if (!pill) return;
                if (r.checked) {
                    pill.style.background = '#ed5528';
                    pill.style.color = 'white';
                } else {
                    pill.style.background = 'white';
                    pill.style.color = '#ed5528';
                }
            });
        }
        document.querySelectorAll('.search-type-radio').forEach(r => {
            r.addEventListener('change', refreshSearchTypePills);
        });
        refreshSearchTypePills();
    </script>

</body>

</html>
