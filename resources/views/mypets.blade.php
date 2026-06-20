<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Pets</title>
    <link rel="stylesheet" href="{{ asset('css/mypets.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>

    <nav>
        <a href="{{ route('home') }}" class="logo_name" style="text-decoration:none; color:inherit; cursor:pointer;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="nav_logo">
            <span>Anis</span>
        </a>
        <ul>
            <li><a class="home_nav" href="{{ route('home') }}">Home</a></li>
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
        @include('partials.profile-sidebar', ['active' => 'pets'])

        <main class="content-area">

            @if (session('success'))
                <div
                    style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:8px; margin-bottom:15px;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    style="background:#f8d7da; color:#721c24; padding:12px 20px; border-radius:8px; margin-bottom:15px;">
                    {{ session('error') }}
                </div>
            @endif

            <div id="main-pets-view">

                {{-- Upcoming Events --}}
                <section class="upcoming-section">
                    <div class="section-header">
                        <h1>Upcoming Events</h1>
                        <p>See your upcoming events here</p>
                    </div>
                    <div class="events-card"
                        style="background:#fff5f2; border-radius:12px; padding:20px; border:1px solid #ffe8e2;">
                        @if ($upcomingEvents->isEmpty())
                            <div style="text-align:center; padding:20px; color:#888;">
                                <i class="fas fa-calendar-xmark"
                                    style="font-size:30px; margin-bottom:10px; color:#ffb3a0;"></i>
                                <p>No upcoming events yet. Add one from your pet's profile!</p>
                            </div>
                        @else
                            @foreach ($upcomingEvents as $event)
                                <div
                                    style="display:flex; align-items:center; justify-content:space-between; padding:12px 15px; margin-bottom:10px; background:white; border-radius:10px; border-left:4px solid {{ $event->is_done ? '#ccc' : '#FF7F50' }}; box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                                    <div style="display:flex; align-items:center; gap:12px; flex:1;">
                                        <form method="POST" action="{{ route('pets.events.toggle', $event) }}"
                                            style="display:inline;">
                                            @csrf
                                            <input type="checkbox" onchange="this.form.submit()"
                                                {{ $event->is_done ? 'checked' : '' }}
                                                style="width:18px; height:18px; accent-color:#FF7F50; cursor:pointer;">
                                        </form>
                                        <div>
                                            <p
                                                style="margin:0; font-weight:600; {{ $event->is_done ? 'text-decoration:line-through; color:#aaa;' : 'color:#333;' }}">
                                                🐾 {{ $event->pet->name }}: {{ $event->title }}
                                            </p>
                                            <p style="margin:0; font-size:0.85rem; color:#888;">
                                                <i class="fas fa-calendar" style="color:#FF7F50;"></i>
                                                {{ $event->event_date->format('d M Y') }}
                                                <i class="fas fa-clock" style="color:#FF7F50; margin-left:8px;"></i>
                                                {{ $event->event_date->format('H:i') }}
                                                @if ($event->description)
                                                    — {{ $event->description }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('pets.events.destroy', $event) }}"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this event?')"
                                            style="background:none; border:none; color:#ff4444; cursor:pointer; padding:5px;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </section>

                {{-- My Pets --}}
                <section class="my-pets-section">
                    <div class="section-header"
                        style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <h1>My Pets</h1>
                            <p>Keep track of your pets here</p>
                        </div>
                        <button onclick="document.getElementById('add-pet-form').style.display='block'"
                            style="background-color:#FF7F50; color:white; padding:10px 20px; border:none; border-radius:8px; cursor:pointer; font-weight:600;">
                            + Add Pet
                        </button>
                    </div>

                    @if ($pets->isEmpty())
                        <div style="text-align:center; padding:40px; color:#888;">
                            <i class="fas fa-paw" style="font-size:50px; margin-bottom:15px;"></i>
                            <h3>You don't have any pets yet</h3>
                            <p>Add your first pet to get started</p>
                        </div>
                    @else
                        <div class="pets-grid">
                            @foreach ($pets as $pet)
                                <div class="pet-card">
                                    <div class="pet-info-header">
                                        <img src="{{ $pet->profile_image ? asset('storage/' . $pet->profile_image) : asset('images/default-avatar.png') }}"
                                            alt="{{ $pet->name }}"
                                            style="width:80px; height:80px; border-radius:50%; object-fit:cover;">
                                        <div class="pet-name-meta">
                                            <h3>{{ $pet->name }}</h3>
                                            <p>({{ ucfirst($pet->type) }} | {{ ucfirst($pet->gender) }})</p>
                                            <p>Added: {{ $pet->created_at->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="pet-stats">
                                        <p>Breed: {{ $pet->breed ?? 'N/A' }}</p>
                                        <p>Age: {{ $pet->age_months ? $pet->age_months . ' months' : 'N/A' }}</p>
                                    </div>
                                    <div style="display:flex; gap:8px; margin-top:10px;">
                                        <button class="manage-btn"
                                            onclick="openProfile(
                                                '{{ $pet->name }}',
                                                '{{ $pet->profile_image ? asset('storage/' . $pet->profile_image) : asset('images/default-avatar.png') }}',
                                                '{{ $pet->age_months ? $pet->age_months . ' months' : 'N/A' }}',
                                                '{{ $pet->breed ?? 'N/A' }}',
                                                {{ $pet->id }}
                                            )">
                                            Manage Profile
                                        </button>
                                        <form method="POST" action="{{ route('mypets.destroy', $pet) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Are you sure you want to remove {{ $pet->name }}?')"
                                                style="background: #ff4444; color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; transition: background 0.2s;"
                                                onmouseover="this.style.background='#9f1239'"
                                                onmouseout="this.style.background='#ff4444'">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Add Pet Form --}}
                    <div id="add-pet-form"
                        style="display:none; margin-top:20px; background:#fff5f2; padding:25px; border-radius:12px; border:1px solid #ffe8e2;">
                        <h3 style="margin-bottom:15px; color:#ed5528;">Add New Pet</h3>
                        <form action="{{ route('mypets.store') }}" enctype="multipart/form-data" method="POST">
                            @csrf

                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                                <div>
                                    <label>Pet Name *</label>
                                    <input type="text" name="name" placeholder="Name" required
                                        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;">
                                </div>
                                <div>
                                    <label>Type *</label>
                                    <select name="type" required
                                        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;">
                                        <option value="dog">Dog</option>
                                        <option value="cat">Cat</option>
                                        <option value="bird">Bird</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div>
                                    <label>Gender *</label>
                                    <select name="gender" required
                                        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </div>
                                <div>
                                    <label>Breed</label>
                                    <input type="text" name="breed" placeholder="Breed"
                                        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;">
                                </div>
                                <div>
                                    <label>Age (months)</label>
                                    <input type="number" name="age_months" placeholder="e.g. 12" min="0"
                                        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;">
                                </div>
                            </div>

                            <div style="margin-bottom:15px;">
                                <label>Description</label>
                                <textarea name="description" placeholder="Tell us about your pet..." rows="3"
                                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;"></textarea>
                            </div>

                            <div style="margin-bottom:15px;">
                                <input type="file" id="fileInput" name="profile_image" accept="image/*"
                                    style="display:none;" onchange="previewImage(event)">
                                <button type="button" onclick="document.getElementById('fileInput').click();"
                                    style="background:white; border:1px solid #ed5528; color:#ed5528; padding:10px 20px; border-radius:8px; cursor:pointer;">
                                    <i class="fa-regular fa-image"></i> Upload Pet Photo
                                </button>
                                <img id="preview-image" src=""
                                    style="display:none; width:100px; margin-top:10px; border-radius:10px;">
                            </div>

                            <div style="display:flex; gap:10px;">
                                <button type="submit"
                                    style="background-color:#FF7F50; color:white; padding:12px 24px; border:none; border-radius:8px; cursor:pointer; font-weight:500;">
                                    Add Pet
                                </button>
                                <button type="button"
                                    onclick="document.getElementById('add-pet-form').style.display='none'"
                                    style="background:white; border:1px solid #ccc; padding:12px 24px; border-radius:8px; cursor:pointer;">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>

            {{-- Pet Profile View --}}
            <div id="pet-profile-view" style="display:none;">
                <div class="profile-detail-header">
                    <div class="section-header">
                        <h1 id="dynamic-name">Profile & Schedule</h1>
                        <p>Manage your pet</p>
                    </div>
                    <button class="back-btn" onclick="closeProfile()">
                        <i class="fas fa-arrow-left"></i> Back
                    </button>
                </div>

                <div class="detail-grid">
                    <div class="detail-left">
                        <img src="" id="dynamic-img" class="profile-large-img"
                            style="width:100%; height:300px; object-fit:cover; border-radius:15px;">
                        <div class="vitals-card">
                            <h3>Vitals & Info</h3>
                            <div class="vital-item"><strong>Age:</strong> <span id="dynamic-age"></span></div>
                            <div class="vital-item"><strong>Breed:</strong> <span id="dynamic-breed"></span></div>
                        </div>
                    </div>

                    <div class="detail-right">
                        <div class="calendar-card">
                            <div class="cal-header">
                                <h3 id="cal-month-year">Jun 2025</h3>
                                <div class="cal-nav">
                                    <i class="fas fa-chevron-left" onclick="changeMonth(-1)"
                                        style="cursor:pointer;"></i>
                                    <i class="fas fa-chevron-right" onclick="changeMonth(1)"
                                        style="cursor:pointer;"></i>
                                </div>
                            </div>
                            <table class="cal-table">
                                <thead>
                                    <tr>
                                        <th>Mo</th>
                                        <th>Tu</th>
                                        <th>We</th>
                                        <th>Th</th>
                                        <th>Fr</th>
                                        <th>Sa</th>
                                        <th>Su</th>
                                    </tr>
                                </thead>
                                <tbody id="calendar-body"></tbody>
                            </table>
                        </div>

                        {{-- Add Event Form --}}
                        <div class="add-event-section">
                            <form id="addEventForm" method="POST" action="">
                                @csrf
                                <input type="hidden" id="current-pet-id" name="pet_id">

                                <div class="input-group">
                                    <label>Event Title *</label>
                                    <input type="text" name="title" id="event-input"
                                        placeholder="e.g. Vet Checkup" required
                                        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;">
                                </div>

                                <div class="input-group" style="margin-top:10px;">
                                    <label>Description</label>
                                    <input type="text" name="description" placeholder="Optional details"
                                        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;">
                                </div>

                                <div class="input-group" style="margin-top:10px;">
                                    <label>Date & Time *</label>
                                    <input type="datetime-local" name="event_date" id="event-date-full" required
                                        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-top:5px;">
                                </div>

                                <button type="submit" class="submit-event-btn"
                                    style="margin-top:15px; background:#FF7F50; color:white; border:none; padding:12px 24px; border-radius:8px; cursor:pointer; font-weight:500; width:100%;">
                                    + Add Event
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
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

    <script src="{{ asset('js/mypets.js') }}"></script>
    @include('partials.chatbot')
</body>

</html>
