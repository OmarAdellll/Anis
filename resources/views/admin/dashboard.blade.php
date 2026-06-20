@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <h1>Welcome, {{ Auth::user()->name }} </h1>
    <p>Here's what's happening on ANIS today.</p>
</div>

{{-- Stats --}}
<div class="stats-grid">
    {{-- Row 1: people --}}
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-building"></i></div>
        <div>
            <div class="stat-value">{{ $totalShelters }}</div>
            <div class="stat-label">Shelters</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#dc3545;"><i class="fas fa-user-slash"></i></div>
        <div>
            <div class="stat-value">{{ $bannedUsers }}</div>
            <div class="stat-label">Banned Users</div>
        </div>
    </div>

    {{-- Row 2: reports --}}
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
        <div>
            <div class="stat-value">{{ $totalReports }}</div>
            <div class="stat-label">Total Reports</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#ed5528;"><i class="fas fa-bullhorn"></i></div>
        <div>
            <div class="stat-value">{{ $activeReports }}</div>
            <div class="stat-label">Active Reports</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#28a745;"><i class="fas fa-circle-check"></i></div>
        <div>
            <div class="stat-value">{{ $resolvedReports }}</div>
            <div class="stat-label">Resolved Reports</div>
        </div>
    </div>

    {{-- Row 3: adoptions --}}
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-paw"></i></div>
        <div>
            <div class="stat-value">{{ $availableListings }}</div>
            <div class="stat-label">Available Listings</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#28a745;"><i class="fas fa-heart"></i></div>
        <div>
            <div class="stat-value">{{ $totalAdoptions }}</div>
            <div class="stat-label">Completed Adoptions</div>
        </div>
    </div>

    {{-- Row 4: things needing attention --}}
    <div class="stat-card">
        <div class="stat-icon" style="color:#b08400;"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ $pendingShelters }}</div>
            <div class="stat-label">Pending Shelters</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#b08400;"><i class="fas fa-hand-holding-heart"></i></div>
        <div>
            <div class="stat-value">{{ $pendingClaims }}</div>
            <div class="stat-label">Claims Awaiting Review</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#b08400;"><i class="fas fa-list-check"></i></div>
        <div>
            <div class="stat-value">{{ $pendingListings }}</div>
            <div class="stat-label">Pending Listings</div>
        </div>
    </div>
</div>


{{-- AI Pet Matching Service ---------------------------------- --}}
<div class="admin-card" id="ai-match-card">
    <div class="card-header">
        <h2>
            <i class="fas fa-magnifying-glass" style="color:#ed5528;margin-right:8px;"></i>
            AI Pet Matching Service
        </h2>
        <button id="ai-rebuild-btn" class="btn btn-info" type="button">
            <i class="fas fa-rotate"></i> Rebuild Index
        </button>
    </div>

    <div id="ai-match-body" style="padding:6px 4px 4px;">
        <div id="ai-match-loading" style="text-align:center;color:#888;padding:20px;">
            <i class="fas fa-spinner fa-spin"></i> Loading service status...
        </div>

        <div id="ai-match-content" style="display:none;">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;">
                <div style="background:#fafafa;border-radius:10px;padding:14px;">
                    <div style="font-size:12px;color:#888;margin-bottom:4px;">Service Status</div>
                    <div id="ai-svc-status" style="font-weight:700;font-size:18px;">—</div>
                </div>
                <div style="background:#fafafa;border-radius:10px;padding:14px;">
                    <div style="font-size:12px;color:#888;margin-bottom:4px;">Indexed Reports</div>
                    <div id="ai-indexed-count" style="font-weight:700;font-size:22px;color:#ed5528;">—</div>
                </div>
                <div style="background:#fafafa;border-radius:10px;padding:14px;">
                    <div style="font-size:12px;color:#888;margin-bottom:4px;">Eligible in DB</div>
                    <div id="ai-eligible-count" style="font-weight:700;font-size:22px;">—</div>
                </div>
                <div style="background:#fafafa;border-radius:10px;padding:14px;">
                    <div style="font-size:12px;color:#888;margin-bottom:4px;">Last Rebuild</div>
                    <div id="ai-last-rebuild" style="font-weight:600;font-size:14px;">—</div>
                </div>
            </div>

            <div id="ai-sync-banner" style="margin-top:14px;padding:10px 14px;border-radius:8px;display:none;font-size:14px;"></div>
        </div>
    </div>
</div>

<script>
(function () {
    const statusUrl  = '{{ route("admin.pet-match.status") }}';
    const rebuildUrl = '{{ route("admin.pet-match.rebuild") }}';
    const csrf       = '{{ csrf_token() }}';

    const loadingEl   = document.getElementById('ai-match-loading');
    const contentEl   = document.getElementById('ai-match-content');
    const svcEl       = document.getElementById('ai-svc-status');
    const indexedEl   = document.getElementById('ai-indexed-count');
    const eligibleEl  = document.getElementById('ai-eligible-count');
    const lastRebEl   = document.getElementById('ai-last-rebuild');
    const bannerEl    = document.getElementById('ai-sync-banner');
    const rebuildBtn  = document.getElementById('ai-rebuild-btn');

    function formatDate(iso) {
        if (!iso) return 'Never';
        const d = new Date(iso);
        return d.toLocaleString('en-GB', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
    }

    async function loadStatus() {
        try {
            const res  = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            render(data);
        } catch (e) {
            console.error(e);
            svcEl.innerHTML = '<span style="color:#dc3545;">● Unreachable</span>';
            loadingEl.style.display = 'none';
            contentEl.style.display = 'block';
        }
    }

    function render(data) {
        loadingEl.style.display = 'none';
        contentEl.style.display = 'block';

        if (data.service_up) {
            svcEl.innerHTML = data.is_rebuilding
                ? '<span style="color:#b08400;">● Rebuilding...</span>'
                : '<span style="color:#28a745;">● Online</span>';
        } else {
            svcEl.innerHTML = '<span style="color:#dc3545;">● Offline</span>';
        }

        indexedEl.textContent  = data.indexed_count !== null ? data.indexed_count : '—';
        eligibleEl.textContent = data.eligible_count;
        lastRebEl.textContent  = formatDate(data.last_rebuild_at);

        if (!data.service_up) {
            bannerEl.style.display = 'block';
            bannerEl.style.background = '#f8d7da';
            bannerEl.style.color = '#721c24';
            bannerEl.innerHTML = '<i class="fas fa-circle-exclamation"></i> The Python AI service is not responding. Start it with <code>python app.py</code> in the <code>ai-service</code> folder.';
        } else if (!data.in_sync) {
            bannerEl.style.display = 'block';
            bannerEl.style.background = '#fff3cd';
            bannerEl.style.color = '#856404';
            bannerEl.innerHTML = '<i class="fas fa-triangle-exclamation"></i> Index is out of sync with the database. Click "Rebuild Index" to refresh.';
        } else {
            bannerEl.style.display = 'block';
            bannerEl.style.background = '#d4edda';
            bannerEl.style.color = '#155724';
            bannerEl.innerHTML = '<i class="fas fa-circle-check"></i> Index is up to date and synced with the database.';
        }
    }

    rebuildBtn.addEventListener('click', async () => {
        const original = rebuildBtn.innerHTML;
        rebuildBtn.disabled = true;
        rebuildBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Triggering...';
        try {
            const res = await fetch(rebuildUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                }
            });
            const data = await res.json();
            alert(data.message || (data.ok ? 'Rebuild triggered.' : 'Failed to trigger rebuild.'));
            // Give Python a moment, then refresh status
            setTimeout(loadStatus, 1500);
            setTimeout(loadStatus, 4000);
        } catch (e) {
            alert('Network error: could not reach the server.');
        } finally {
            rebuildBtn.disabled = false;
            rebuildBtn.innerHTML = original;
        }
    });

    loadStatus();
})();
</script>


{{-- Pending Shelters Alert --}}
@if($pendingShelters > 0)
<div class="admin-card">
    <div class="card-header">
        <h2><i class="fas fa-exclamation-triangle" style="color:var(--warning);margin-right:8px;"></i>
            Shelters Awaiting Approval ({{ $pendingShelters }})
        </h2>
        <a href="{{ route('admin.shelters') }}" class="btn btn-warning">View All</a>
    </div>
    <div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Shelter</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentPendingShelters as $shelter)
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar-placeholder">{{ strtoupper(substr($shelter->name,0,1)) }}</div>
                            <div class="user-info-text">
                                <strong>{{ $shelter->name }}</strong>
                                <span>{{ $shelter->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td>{{ $shelter->city }}</td>
                    <td>{{ $shelter->phone }}</td>
                    <td>{{ $shelter->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="btn-group">
                            <form method="POST" action="{{ route('admin.shelters.approve', $shelter) }}">
                                @csrf
                                <button class="btn btn-success"><i class="fas fa-check"></i> Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.shelters.reject', $shelter) }}">
                                @csrf
                                <button class="btn btn-danger"><i class="fas fa-times"></i> Reject</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Recent Users + Recent Posts --}}
<div class="dash-grid">
    <div class="admin-card">
        <div class="card-header">
            <h2>Recent Users</h2>
            <a href="{{ route('admin.users') }}" class="btn btn-info">View All</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr><th>User</th><th>Status</th><th>Joined</th></tr>
            </thead>
            <tbody>
                @forelse($recentUsers as $user)
                <tr>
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
                    <td>{{ $user->created_at->format('d M') }}</td>
                </tr>
                @empty
                    <tr><td colspan="3" style="text-align:center;color:#999;padding:20px;">No users yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

   <div class="admin-card">
    <div class="card-header">
        <h2>Recent Reports</h2>
        <a href="{{ route('admin.reports') }}" class="btn btn-info">View All</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr><th>Title</th><th>Type</th><th>Date</th></tr>
        </thead>
        <tbody>
            @forelse($recentReports as $report)
            <tr>
                <td>{{ Str::limit($report->title, 30) }}</td>
                <td><span class="badge badge-{{ $report->type }}">{{ ucfirst($report->type) }}</span></td>
                <td>{{ $report->created_at->format('d M') }}</td>
            </tr>
            @empty
                <tr><td colspan="3" style="text-align:center;color:#999;padding:20px;">No reports yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

@endsection