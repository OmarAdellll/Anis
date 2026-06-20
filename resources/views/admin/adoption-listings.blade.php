@extends('admin.layout')
@section('title', 'Adoption Listings')

@section('content')

<div class="page-header">
    <h1>Adoption Listings</h1>
    <p>Review new adoption listings submitted by users and shelters.</p>
</div>

<div style="margin-bottom:20px;">
    <input type="text" id="admin-search" placeholder=" Search recent listings by pet name, breed, owner, or status..."
           style="width:100%; padding:12px 16px; border:1px solid #ddd; border-radius:8px; font-size:0.95rem;"
           oninput="filterAdminTable('admin-search', 'admin-listings-table')">
    <p style="font-size:0.8rem; color:#888; margin-top:6px;">Search only filters the "Recent Listings" table below, not the pending approval cards.</p>
</div>

@if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:8px; margin-bottom:20px;">
         {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div style="background:#f8d7da; color:#721c24; padding:12px 20px; border-radius:8px; margin-bottom:20px;">
        @foreach($errors->all() as $error)
            <p style="margin:0"> {{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- ── Pending listings (awaiting approval) ── --}}
<div class="admin-card" style="margin-bottom:24px;">
    <div class="card-header">
        <h2>
            <i class="fas fa-clock" style="color:#b08400; margin-right:8px;"></i>
            Awaiting Approval ({{ $pendingListings->count() }})
        </h2>
    </div>

    @if($pendingListings->isEmpty())
        <div class="empty-state" style="padding:30px 20px; text-align:center; color:#999;">
            <i class="fas fa-check-circle" style="font-size:40px; color:#28a745; margin-bottom:10px;"></i>
            <p>No listings awaiting approval. </p>
        </div>
    @else
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(340px, 1fr)); gap:18px; padding:20px;">
            @foreach($pendingListings as $listing)
                @php
                    $imgUrl = $listing->image ? asset('storage/'.$listing->image) : asset('images/placeholder-pet.jpg');
                    $ownerName = $listing->ownerName();
                    $ownerKind = $listing->ownerKind();
                @endphp
                <div style="border:1px solid #eee; border-radius:10px; overflow:hidden; background:white;">
                    <img src="{{ $imgUrl }}"
                         style="width:100%; height:200px; object-fit:cover; cursor:zoom-in;"
                         onclick="openImageModal('{{ $imgUrl }}')">

                    <div style="padding:14px;">
                        <h3 style="margin:0 0 4px; color:#333;">{{ $listing->name }}</h3>
                        <p style="margin:0 0 10px; font-size:0.85rem; color:#666;">
                            {{ ucfirst($listing->animal_type) }}
                            @if($listing->breed) · {{ $listing->breed }} @endif
                            · {{ ucfirst($listing->gender) }}
                            @if($listing->age_months) · {{ $listing->age_months }} mo. @endif
                        </p>

                        <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
                            <i class="fas fa-{{ $listing->user_id ? 'user' : 'building' }}" style="color:#ed5528;"></i>
                            <strong>{{ $ownerName }}</strong>
                            <span style="font-size:11px; color:#999;">({{ $ownerKind }})</span>
                        </div>

                        @if($listing->description)
                            <div style="background:#f9f9f9; padding:10px; border-radius:6px; font-size:13px; margin-bottom:10px; max-height:80px; overflow:auto;">
                                {{ $listing->description }}
                            </div>
                        @endif

                        <p style="font-size:12px; color:#888; margin-bottom:4px;">
                            <i class="fas fa-phone"></i> {{ $listing->contact_phone }}
                        </p>
                        <p style="font-size:12px; color:#888; margin-bottom:10px;">
                            <i class="fas fa-envelope"></i> {{ $listing->contact_email }}
                        </p>

                        <p style="font-size:11px; color:#aaa; margin-bottom:12px;">
                            <i class="far fa-clock"></i> Submitted {{ $listing->created_at->diffForHumans() }}
                        </p>

                        <div style="display:flex; gap:6px;">
                            <form method="POST" action="{{ route('admin.adoption-listings.approve', $listing) }}"
                                  style="flex:1;"
                                  onsubmit="return confirm('Approve this listing? It will become visible on the public adoption page.');">
                                @csrf
                                <button class="btn btn-success" style="width:100%;">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.adoption-listings.reject', $listing) }}"
                                  style="flex:1;"
                                  onsubmit="return confirm('Reject this listing? The image will be deleted and the user will see it as rejected.');">
                                @csrf
                                <button class="btn btn-danger" style="width:100%;">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- ── Other listings (all statuses, recent first) ── --}}
<div class="admin-card">
    <div class="card-header">
        <h2>Recent Listings ({{ $otherListings->count() }})</h2>
    </div>
    <table class="admin-table" id="admin-listings-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Pet</th>
                <th>Posted By</th>
                <th>Type</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($otherListings as $listing)
                @php
                    $statusClass = match($listing->status) {
                        'available'            => 'approved',
                        'adoption_in_progress' => 'pending',
                        'adopted'              => 'approved',
                        'rejected'             => 'rejected',
                        default                => 'pending',
                    };
                    $imgUrl = $listing->image ? asset('storage/'.$listing->image) : asset('images/placeholder-pet.jpg');
                @endphp
                <tr>
                    <td>{{ $listing->id }}</td>
                    <td>
                        <img src="{{ $imgUrl }}" alt="{{ $listing->name }}" class="admin-thumb"
                             onclick="openImageModal('{{ $imgUrl }}')">
                    </td>
                    <td>
                        <strong>{{ $listing->name }}</strong>
                        <br>
                        <small style="color:#888;">{{ ucfirst($listing->animal_type) }} · {{ ucfirst($listing->gender) }}</small>
                    </td>
                    <td>
                        @php
                            $ownerName = $listing->ownerName();
                            $ownerKind = $listing->ownerKind();
                        @endphp
                        <div class="user-cell">
                            <div class="user-avatar-placeholder">{{ strtoupper(substr($ownerName, 0, 1)) }}</div>
                            <div class="user-info-text">
                                <strong>{{ $ownerName }}</strong>
                                <small style="display:block; color:#888; font-size:0.75rem;">{{ $ownerKind }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ ucfirst($listing->animal_type) }}</td>
                    <td>
                        <span class="badge badge-{{ $statusClass }}">
                            {{ ucfirst(str_replace('_', ' ', $listing->status)) }}
                        </span>
                    </td>
                    <td>{{ $listing->created_at->format('d M Y') }}</td>
                    <td>
                        <button class="btn btn-danger"
                                onclick="confirmDelete('{{ route('admin.adoption-listings.delete', $listing) }}', '{{ addslashes($listing->name) }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <p style="text-align:center; color:#999; padding:20px;">No previous listings.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ── Delete Modal ── --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon"><i class="fas fa-trash"></i></div>
        <h3>Delete Listing</h3>
        <p>Are you sure you want to permanently delete: <strong id="deleteTargetName"></strong>?</p>
        <p style="font-size:0.85rem; color:#888;">All adoption requests for this listing will also be deleted.</p>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-confirm-delete">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

{{-- ── Image lightbox ── --}}
<div id="imageModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:1000; justify-content:center; align-items:center; padding:40px;"
     onclick="closeImageModal()">
    <img id="imageModalImg" src="" style="max-width:90%; max-height:90vh; border-radius:10px;">
</div>

<script>
    function confirmDelete(url, name) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteTargetName').textContent = name;
        document.getElementById('deleteModal').classList.add('active');
    }
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    function openImageModal(src) {
        document.getElementById('imageModalImg').src = src;
        document.getElementById('imageModal').style.display = 'flex';
    }
    function closeImageModal() {
        document.getElementById('imageModal').style.display = 'none';
    }

    function filterAdminTable(inputId, tableId) {
        const q = document.getElementById(inputId).value.toLowerCase().trim();
        const rows = document.getElementById(tableId).querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = !q || text.includes(q) ? '' : 'none';
        });
    }
</script>

@endsection