@extends('admin.layout')

@section('title', 'My Profile')

@section('content')

<link rel="stylesheet" href="{{ asset('css/profile.css') }}">

{{-- Confirmation Modal --}}
<div id="confirmModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:white; padding:30px; border-radius:12px; text-align:center; width:350px; box-shadow:0 4px 20px rgba(0,0,0,0.2);">
        <i class="fas fa-save" style="font-size:40px; color:#FF7F50; margin-bottom:15px;"></i>
        <h3 style="margin-bottom:10px;">Save Changes?</h3>
        <p style="color:#666; margin-bottom:20px;">Are you sure you want to save your profile changes?</p>
        <div style="display:flex; gap:10px; justify-content:center;">
            <button onclick="cancelSave()" style="padding:10px 24px; border:1px solid #ccc; border-radius:8px; background:white; cursor:pointer;">Cancel</button>
            <button onclick="confirmSave()" style="padding:10px 24px; background:#FF7F50; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:500;">Yes, Save</button>
        </div>
    </div>
</div>

<form id="profileUpdateForm" method="POST" action="{{ route('admin.profile.update') }}"
    enctype="multipart/form-data" style="flex:1;">
    @csrf

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:8px; margin-bottom:15px;">
             {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#f8d7da; color:#721c24; padding:12px 20px; border-radius:8px; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p style="margin:0"> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <main class="profile-content">
        <div class="content-header">
            <h1>Account</h1>
            <p>Real-Time information</p>
        </div>

        <hr class="divider">

        <section class="profile-pic-section">
            <img id="profileImage"
                src="{{ $user->profile_image
                    ? asset('storage/' . $user->profile_image)
                    : asset('images/default-avatar.png') }}"
                alt="Profile"
                style="width:100px; height:100px; border-radius:50%; object-fit:cover;">
            <div class="pic-info">
                <h3>Welcome, {{ Auth::user()->name }}</h3>
                <br>
                <input type="file" id="fileInput" name="profile_image"
                    accept="image/*" style="display:none;">
                <button type="button" class="btn-upload"
                    onclick="document.getElementById('fileInput').click();">
                    <i class="fa-regular fa-image"></i> Upload New Picture
                </button>
            </div>
        </section>

        <section class="form-group">
            <h3>Full Name</h3>
            <div class="row">
                <div class="col">
                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="first_name" placeholder="First Name"
                        value="{{ old('first_name', explode(' ', $user->name)[0] ?? '') }}">
                </div>
                <div class="col">
                    <label for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="last_name" placeholder="Last Name"
                        value="{{ old('last_name', explode(' ', $user->name)[1] ?? '') }}">
                </div>
            </div>
        </section>

        <hr class="divider">

        @if(!Auth::user()->google_id && !Auth::user()->facebook_id)
        <section class="form-group">
            <h3>Contact email</h3>
            <p class="field-desc">Manage Your account Email address</p>
            <div class="row email-row">
                <div class="col-email">
                    <label for="userEmail">Email</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-regular fa-envelope prefix"></i>
                        <input type="email" id="userEmail" name="email"
                            placeholder="Example@gmail.com"
                            value="{{ old('email', $user->email) }}">
                    </div>
                </div>
            </div>
        </section>
        <hr class="divider">
        @endif

        <hr class="divider">

        @if(!Auth::user()->google_id && !Auth::user()->facebook_id)
        <section class="form-group">
            <h3>Password</h3>
            <p class="field-desc">Change Your Password (optional)</p>
            <div class="row">
                <div class="col">
                    <label for="currentPass">Current Password</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-lock prefix"></i>
                        <input type="password" id="currentPass" name="current_password"
                            placeholder="Enter current password">
                    </div>
                </div>
                <div class="col">
                    <label for="newPass">New Password</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-lock prefix"></i>
                        <input type="password" id="newPass" name="new_password"
                            placeholder="At least 8 characters">
                    </div>
                </div>
            </div>
        </section>
        @endif

        <div class="save-section" style="margin-top:20px;">
            <button type="button" onclick="showConfirm()"
                style="background-color:#FF7F50; color:white; padding:12px 24px; border:none; border-radius:8px; cursor:pointer; font-weight:500;">
                Save Changes
            </button>
        </div>
    </main>
</form>

<script>
    document.getElementById('fileInput').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImage').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    function showConfirm() {
        document.getElementById('confirmModal').style.display = 'flex';
    }

    function cancelSave() {
        document.getElementById('confirmModal').style.display = 'none';
    }

    function confirmSave() {
        document.getElementById('confirmModal').style.display = 'none';
        document.getElementById('profileUpdateForm').submit();
    }
</script>

@endsection