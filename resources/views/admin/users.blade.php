@extends('admin.layout')
@section('title', 'Manage Users')

@section('content')

<div class="page-header">
    <h1>Users</h1>
    <p>Manage all registered users on the platform.</p>
</div>

<div style="margin-bottom:20px;">
    <input type="text" id="admin-search" placeholder=" Search users by name, email, or status..."
           style="width:100%; padding:12px 16px; border:1px solid #ddd; border-radius:8px; font-size:0.95rem;"
           oninput="filterAdminTable('admin-search', 'admin-users-table')">
</div>

<div class="admin-card">
    <div class="card-header">
        <h2>All Users ({{ $users->count() }})</h2>
    </div>
    <table class="admin-table" id="admin-users-table">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Status</th>
                <th>Pets</th>
                <th>Reports</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>
                    <div class="user-cell">
                        @if($user->profile_image)
                            <img src="{{ asset('storage/'.$user->profile_image) }}" class="user-avatar">
                        @else
                            <div class="user-avatar-placeholder">{{ strtoupper(substr($user->name,0,1)) }}</div>
                        @endif
                        <div class="user-info-text">
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                    </div>
                </td>
                <td><span class="badge badge-{{ $user->status }}">{{ ucfirst($user->status) }}</span></td>
                <td>{{ $user->userPets->count() }}</td>
                <td>{{ $user->strayReports->count() }}</td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <div class="btn-group">
                        @if($user->status === 'active')
                            <form method="POST" action="{{ route('admin.users.ban', $user) }}">
                                @csrf
                                <button class="btn btn-danger"><i class="fas fa-ban"></i> Ban</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.users.unban', $user) }}">
                                @csrf
                                <button class="btn btn-success"><i class="fas fa-check"></i> Unban</button>
                            </form>
                        @endif
                        <button class="btn btn-danger"
                            onclick="confirmDelete('{{ route('admin.users.delete', $user) }}', '{{ addslashes($user->name) }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>No users found.</p>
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
        <h3>Delete User</h3>
        <p>Are you sure you want to permanently delete <strong id="deleteTargetName"></strong>?
           This will also delete all their reports, pets, and data.</p>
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