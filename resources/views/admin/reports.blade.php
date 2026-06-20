@extends('admin.layout')
@section('title', 'Stray Reports')

@section('content')

<div class="page-header">
    <h1>Stray Reports</h1>
    <p>Manage all lost, found, and stray animal reports.</p>
</div>

<div style="margin-bottom:20px;">
    <input type="text" id="admin-search" placeholder=" Search by title, reporter, governorate, or status..."
           style="width:100%; padding:12px 16px; border:1px solid #ddd; border-radius:8px; font-size:0.95rem;"
           oninput="filterAdminTable('admin-search', 'admin-reports-table')">
</div>

<div class="admin-card">
    <div class="card-header">
        <h2>All Reports ({{ $reports->count() }})</h2>
        <div style="display:flex;gap:8px;">
            <span class="badge badge-rejected">{{ $reports->where('type','lost')->count() }} Lost</span>
            <span class="badge badge-approved">{{ $reports->where('type','found')->count() }} Found</span>
            <span class="badge badge-pending">{{ $reports->where('type','stray')->count() }} Stray</span>
        </div>
    </div>
    <table class="admin-table" id="admin-reports-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Title</th>
                <th>Reported By</th>
                <th>Type</th>
                <th>Status</th>
                <th>Location</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
            @php
                $imgUrl = $report->image ? asset('storage/'.$report->image) : asset('images/placeholder-pet.jpg');
            @endphp
            <tr>
                <td>{{ $report->id }}</td>
                <td>
                    <img src="{{ $imgUrl }}" alt="report photo" class="admin-thumb"
                         onclick="openImageModal('{{ $imgUrl }}')">
                </td>
                <td><strong>{{ Str::limit($report->title, 35) }}</strong></td>
                <td>
                    @php
                        $reporterName = $report->reporterName();
                        $reporterKind = $report->user_id ? 'User' : ($report->shelter_id ? 'Shelter' : '—');
                    @endphp
                    <div class="user-cell">
                        <div class="user-avatar-placeholder">{{ strtoupper(substr($reporterName, 0, 1)) }}</div>
                        <div class="user-info-text">
                            <strong>{{ $reporterName }}</strong>
                            <small style="display:block; color:#888; font-size:0.75rem;">{{ $reporterKind }}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="badge badge-{{ $report->type }}">{{ ucfirst($report->type) }}</span>
                </td>
                <td>
                    <span class="badge badge-{{ $report->status }}">{{ ucfirst(str_replace('_',' ',$report->status)) }}</span>
                </td>
                <td>{{ $report->location ?? '—' }}</td>
                <td>{{ $report->created_at->format('d M Y') }}</td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-danger"
                            onclick="confirmDelete('{{ route('admin.reports.delete', $report) }}', '{{ addslashes($report->title) }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9">
                    <div class="empty-state">
                        <i class="fas fa-newspaper"></i>
                        <p>No reports found.</p>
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
        <h3>Delete Report</h3>
        <p>Are you sure you want to permanently delete: <strong id="deleteTargetName"></strong>?</p>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancel</button>
            <form id="deleteForm" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-confirm-delete">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

{{-- ── Image lightbox ── --}}
<div id="imageModal"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:1000; justify-content:center; align-items:center; padding:40px;"
     onclick="closeImageModal()">
    <img id="imageModalImg" src="" style="max-width:90%; max-height:90vh; border-radius:10px;">
</div>

<script>
// ── Image lightbox ────────────────────────────────────────
function openImageModal(src) {
    document.getElementById('imageModalImg').src = src;
    document.getElementById('imageModal').style.display = 'flex';
}
function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
}

// ── Delete modal ──────────────────────────────────────────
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

// ── Table search filter ───────────────────────────────────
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