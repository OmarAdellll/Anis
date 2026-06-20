@extends('admin.layout')
@section('title', 'Manage Shelters')

@section('content')

<div class="page-header">
    <h1>Shelters</h1>
    <p>Approve, reject, and manage shelter accounts.</p>
</div>

<div style="margin-bottom:20px;">
    <input type="text" id="admin-search" placeholder=" Search shelters by name, email, city, or status..."
           style="width:100%; padding:12px 16px; border:1px solid #ddd; border-radius:8px; font-size:0.95rem;"
           oninput="filterAdminTable('admin-search', 'admin-shelters-table')">
</div>

<div class="admin-card">
    <div class="card-header">
        <h2>All Shelters ({{ $shelters->count() }})</h2>
        <div style="display:flex;gap:8px;">
            <span class="badge badge-pending">{{ $shelters->where('status','pending')->count() }} Pending</span>
            <span class="badge badge-approved">{{ $shelters->where('status','approved')->count() }} Approved</span>
            <span class="badge badge-rejected">{{ $shelters->where('status','rejected')->count() }} Rejected</span>
        </div>
    </div>
    <table class="admin-table" id="admin-shelters-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Shelter</th>
                <th>Location</th>
                <th>Phone</th>
                <th>Pets</th>
                <th>Status</th>
                <th>Registered</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($shelters as $shelter)
            <tr>
                <td>{{ $shelter->id }}</td>
                <td>
                    <div class="user-cell">
                        <div class="user-avatar-placeholder">{{ strtoupper(substr($shelter->name,0,1)) }}</div>
                        <div class="user-info-text">
                            <strong>{{ $shelter->name }}</strong>
                            <span>{{ $shelter->email }}</span>
                        </div>
                    </div>
                </td>
                <td>{{ $shelter->city }}, {{ Str::limit($shelter->address, 20) }}</td>
                <td>{{ $shelter->phone }}</td>
                <td>{{ $shelter->pets->count() }}</td>
                <td><span class="badge badge-{{ $shelter->status }}">{{ ucfirst($shelter->status) }}</span></td>
                <td>{{ $shelter->created_at->format('d M Y') }}</td>
                <td>
                    <div class="btn-group">
                        @if($shelter->status === 'pending')
                            <form method="POST" action="{{ route('admin.shelters.approve', $shelter) }}">
                                @csrf
                                <button class="btn btn-success"><i class="fas fa-check"></i> Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.shelters.reject', $shelter) }}">
                                @csrf
                                <button class="btn btn-warning"><i class="fas fa-times"></i> Reject</button>
                            </form>
                        @elseif($shelter->status === 'approved')
                            <form method="POST" action="{{ route('admin.shelters.reject', $shelter) }}">
                                @csrf
                                <button class="btn btn-warning"><i class="fas fa-ban"></i> Revoke</button>
                            </form>
                        @elseif($shelter->status === 'rejected')
                            <form method="POST" action="{{ route('admin.shelters.approve', $shelter) }}">
                                @csrf
                                <button class="btn btn-success"><i class="fas fa-redo"></i> Re-approve</button>
                            </form>
                        @endif
                        <button class="btn btn-danger"
                            onclick="confirmDelete('{{ route('admin.shelters.delete', $shelter) }}', '{{ addslashes($shelter->name) }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <i class="fas fa-building"></i>
                        <p>No shelters registered yet.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Delete Modal --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon"><i class="fas fa-trash"></i></div>
        <h3>Delete Shelter</h3>
        <p>Are you sure you want to permanently delete <strong id="deleteTargetName"></strong>?
           This will also delete all their pets and adoption data.</p>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancel</button>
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
function closeModal() {
    document.getElementById('deleteModal').classList.remove('active');
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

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