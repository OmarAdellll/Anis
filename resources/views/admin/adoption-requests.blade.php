@extends('admin.layout')
@section('title', 'Adoption Requests')

@section('content')

<div class="page-header">
    <h1>Adoption Requests</h1>
    <p>Recent adoption requests across the platform. Owners decide approval — admin can step in only if needed.</p>
</div>

@if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:8px; margin-bottom:20px;">
         {{ session('success') }}
    </div>
@endif

<div class="admin-card">
    <div class="card-header">
        <h2>All Requests ({{ $requests->count() }})</h2>
        <div style="display:flex;gap:8px;">
            <span class="badge badge-pending">{{ $requests->where('status', 'pending')->count() }} Pending</span>
            <span class="badge badge-approved">{{ $requests->where('status', 'approved')->count() }} Approved</span>
            <span class="badge badge-rejected">{{ $requests->where('status', 'rejected')->count() }} Rejected</span>
        </div>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Listing</th>
                <th>Listing Owner</th>
                <th>Requester</th>
                <th>Message</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $req)
                @php
                    $listing = $req->listing;
                    $ownerName = $listing ? $listing->ownerName() : 'Listing deleted';
                    $ownerKind = $listing ? $listing->ownerKind() : '—';

                    $requesterName = $req->requesterName();
                    $requesterKind = $req->requesterKind();
                @endphp
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>
                        @if($listing)
                            <strong>{{ $listing->name }}</strong>
                            <br>
                            <small style="color:#888;">{{ ucfirst($listing->animal_type) }}</small>
                        @else
                            <em style="color:#999;">deleted</em>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $ownerName }}</strong>
                        <small style="display:block; color:#888; font-size:0.75rem;">{{ $ownerKind }}</small>
                    </td>
                    <td>
                        <strong>{{ $requesterName }}</strong>
                        <small style="display:block; color:#888; font-size:0.75rem;">{{ $requesterKind }}</small>
                    </td>
                    <td style="max-width:240px;">
                        <div style="max-height:60px; overflow:auto; font-size:0.85rem; color:#555;">
                            {{ $req->message }}
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
                    </td>
                    <td>{{ $req->created_at->format('d M Y') }}</td>
                    <td>
                        <button class="btn btn-danger"
                                onclick="confirmDelete('{{ route('admin.adoption-requests.delete', $req) }}', 'request #{{ $req->id }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state" style="padding:30px; text-align:center; color:#999;">
                            <i class="fas fa-paper-plane" style="font-size:40px; color:#ed5528; margin-bottom:10px;"></i>
                            <p>No adoption requests yet.</p>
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
        <h3>Delete Request</h3>
        <p>Are you sure you want to permanently delete: <strong id="deleteTargetName"></strong>?</p>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-confirm-delete">Yes, Delete</button>
            </form>
        </div>
    </div>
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
</script>

@endsection