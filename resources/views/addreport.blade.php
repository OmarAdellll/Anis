<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anis — Add Report</title>
    <link rel="stylesheet" href="{{ asset('css/addreport.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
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

    <div class="content">

        {{-- Validation errors --}}
        @if ($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:12px 20px; border-radius:8px; margin-bottom:15px;">
                @foreach ($errors->all() as $error)
                    <p style="margin:0"> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <h2>Report an animal</h2>

            <div class="section">
                <h3>Type of animal</h3>
                <p>Tell us the type of the animal</p>

                <div class="options">
                    <input type="radio" name="animal_type" id="dog" value="dog"
                        {{ old('animal_type', 'dog') === 'dog' ? 'checked' : '' }}>
                    <label for="dog">Dog</label>

                    <input type="radio" name="animal_type" id="cat" value="cat"
                        {{ old('animal_type') === 'cat' ? 'checked' : '' }}>
                    <label for="cat">Cat</label>

                    <input type="radio" name="animal_type" id="other" value="other"
                        {{ old('animal_type') === 'other' ? 'checked' : '' }}>
                    <label for="other">Others</label>
                </div>
            </div>

            <div class="section">
                <h3>Condition of the animal</h3>
                <p>Provide us with the condition of the animal</p>

                <div class="options">
                    @php $oldCondition = old('condition', []); @endphp

                    <input type="checkbox" name="condition[]" id="sick" value="Sick"
                        {{ in_array('Sick', $oldCondition) ? 'checked' : '' }}>
                    <label for="sick">Sick</label>

                    <input type="checkbox" name="condition[]" id="injured" value="Injured"
                        {{ in_array('Injured', $oldCondition) ? 'checked' : '' }}>
                    <label for="injured">Injured</label>

                    <input type="checkbox" name="condition[]" id="lost" value="Lost"
                        {{ in_array('Lost', $oldCondition) ? 'checked' : '' }}>
                    <label for="lost">Lost</label>

                    <input type="checkbox" name="condition[]" id="aggressive" value="Aggressive"
                        {{ in_array('Aggressive', $oldCondition) ? 'checked' : '' }}>
                    <label for="aggressive">Aggressive</label>

                    <input type="checkbox" name="condition[]" id="normal" value="Normal"
                        {{ in_array('Normal', $oldCondition) ? 'checked' : '' }}>
                    <label for="normal">Normal</label>

                    <input type="checkbox" name="condition[]" id="hydrophobic" value="Hydrophobic"
                        {{ in_array('Hydrophobic', $oldCondition) ? 'checked' : '' }}>
                    <label for="hydrophobic">Hydrophobic</label>
                </div>
            </div>

            <div class="section">
                <h3>Describe His condition</h3>
                <p>Provide us more details on his condition</p>
                <textarea name="description" placeholder="Write details here...">{{ old('description') }}</textarea>
            </div>

            <div class="section">
                <h3>Animal Location</h3>
                <p>Tell us where exactly you found the animal (street, neighborhood, landmark)</p>
                <input class="location" name="location" type="text"
                    placeholder="6th street, 6th October, Giza, Egypt" value="{{ old('location') }}">
            </div>

            <div class="section">
                <h3>Pin location on map (optional)</h3>
                <p>Click "Use my location" or click directly on the map to drop a pin. Drag the pin to refine.</p>

                <div class="map-controls">
                    <button type="button" class="map-btn" id="locate-btn">
                        <i class="fa-solid fa-location-crosshairs"></i> Use my current location
                    </button>
                    <button type="button" class="map-btn clear-btn" id="clear-pin-btn" style="display:none;">
                        <i class="fa-solid fa-xmark"></i> Clear pin
                    </button>
                </div>

                <div id="location-map"></div>

                <div class="map-status" id="map-status">No pin yet — location is optional.</div>

                {{-- Hidden inputs that get filled by the map --}}
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
            </div>

            <div class="section">
                <h3>Governorate</h3>
                <p>Select the governorate where the animal was found</p>
                <select name="governorate" required>
                    <option value="" disabled {{ old('governorate') ? '' : 'selected' }}>Governorate</option>
                    @foreach (['Cairo', 'Giza', 'Alexandria', 'Port Said', 'Suez', 'Ismailia', 'Dakahlia', 'Damietta', 'El Beheira', 'El Gharbeia', 'Kafr El-Sheikh', 'Menofia', 'Qalyubia', 'Sharqia', 'Asyut', 'Aswan', 'Beni Suef', 'Fayoum', 'Luxor', 'Minya', 'Qena', 'Sohag', 'Matrouh', 'New valley', 'North Sinai', 'Red sea', 'South Sinai'] as $gov)
                        <option value="{{ $gov }}" {{ old('governorate') === $gov ? 'selected' : '' }}>
                            {{ $gov }}</option>
                    @endforeach
                </select>
            </div>

            <div class="section">
                <h3>Attach an image</h3>
                <p>Provide us with an image of the animal (required)</p>
                <input type="file" id="file" name="image" accept="image/*" required>
                <label for="file" class="file-btn">📷 Choose a File</label>

                <div class="preview-container">
                    <img id="preview">
                    <button type="button" id="remove-img">×</button>
                </div>
            </div>

            <div><input type="submit" value="Submit Report"></div>
        </form>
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
        document.addEventListener("DOMContentLoaded", function() {
            const fileInput = document.getElementById("file");
            const preview = document.getElementById("preview");
            const container = document.querySelector(".preview-container");
            const removeBtn = document.getElementById("remove-img");

            fileInput.addEventListener("change", function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        container.style.display = "block";
                    };
                    reader.readAsDataURL(file);
                }
            });

            removeBtn.addEventListener("click", function() {
                fileInput.value = "";
                preview.src = "";
                container.style.display = "none";
            });
        });
    </script>

    {{-- Leaflet JS + location picker logic --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Default center: Cairo, Egypt
            const defaultCenter = [30.0444, 31.2357];

            const map = L.map('location-map').setView(defaultCenter, 6);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19,
            }).addTo(map);

            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const locateBtn = document.getElementById('locate-btn');
            const clearBtn = document.getElementById('clear-pin-btn');
            const statusEl = document.getElementById('map-status');

            let marker = null;

            function placeMarker(lat, lng, zoomTo = true) {
                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else {
                    marker = L.marker([lat, lng], {
                        draggable: true
                    }).addTo(map);
                    marker.on('dragend', function(e) {
                        const pos = e.target.getLatLng();
                        updateInputs(pos.lat, pos.lng);
                    });
                }
                updateInputs(lat, lng);
                if (zoomTo) map.setView([lat, lng], 16);
            }

            function updateInputs(lat, lng) {
                latInput.value = lat.toFixed(7);
                lngInput.value = lng.toFixed(7);
                statusEl.textContent = `Pin set at ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                statusEl.className = 'map-status has-pin';
                clearBtn.style.display = 'inline-flex';
            }

            function clearPin() {
                if (marker) {
                    map.removeLayer(marker);
                    marker = null;
                }
                latInput.value = '';
                lngInput.value = '';
                statusEl.textContent = 'No pin yet — location is optional.';
                statusEl.className = 'map-status';
                clearBtn.style.display = 'none';
            }

            // Click on map to drop pin
            map.on('click', function(e) {
                placeMarker(e.latlng.lat, e.latlng.lng, false);
            });

            // "Use my location" button
            locateBtn.addEventListener('click', function() {
                if (!navigator.geolocation) {
                    statusEl.textContent = 'Your browser does not support geolocation.';
                    statusEl.className = 'map-status error';
                    return;
                }

                statusEl.textContent = 'Getting your location...';
                statusEl.className = 'map-status';
                locateBtn.disabled = true;

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        placeMarker(position.coords.latitude, position.coords.longitude);
                        locateBtn.disabled = false;
                    },
                    function(error) {
                        let msg = 'Could not get location.';
                        if (error.code === 1) msg = 'Permission denied. Please allow location access.';
                        if (error.code === 2) msg =
                            'Location unavailable. Try clicking on the map instead.';
                        if (error.code === 3) msg = 'Location request timed out.';
                        statusEl.textContent = msg;
                        statusEl.className = 'map-status error';
                        locateBtn.disabled = false;
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            });

            clearBtn.addEventListener('click', clearPin);

            // If old() values exist (e.g. validation error), restore the pin
            const oldLat = parseFloat(latInput.value);
            const oldLng = parseFloat(lngInput.value);
            if (!isNaN(oldLat) && !isNaN(oldLng)) {
                placeMarker(oldLat, oldLng);
            }

            // Fix Leaflet sizing if it loads before the page settles
            setTimeout(() => map.invalidateSize(), 200);
        });
    </script>

</body>

</html>
