@extends('admin.layout')
@section('title', 'Rescue Claims')

@section('content')

<div class="page-header">
    <h1>Rescue Claims</h1>
    <p>Review submitted proof images and decide who actually rescued each animal.</p>
</div>

@if($reportsWithClaims->isEmpty())
    <div class="admin-card">
        <div class="empty-state" style="padding:60px 20px; text-align:center;">
            <i class="fas fa-hand-holding-heart" style="font-size:50px; color:#ff784f; margin-bottom:15px;"></i>
            <p>No rescue claims awaiting review.</p>
            <p style="color:#999; font-size:14px;">Claims will appear here once rescuers upload their proof images.</p>
        </div>
    </div>
@else
    @foreach($reportsWithClaims as $report)
        @php
            $reporterName = $report->reporterName();
            $reporterKind = $report->user_id ? 'User' : ($report->shelter_id ? 'Shelter' : '—');
        @endphp
        <div class="admin-card" style="margin-bottom:24px;">
            <div class="card-header" style="border-bottom:1px solid #f0f0f0;">
                <h2>
                    <i class="fas fa-paw" style="color:#ff784f;margin-right:8px;"></i>
                    {{ $report->title }}
                </h2>
                <div style="display:flex; gap:8px; align-items:center;">
                    <span class="badge badge-{{ $report->type }}">{{ ucfirst($report->type) }}</span>
                    <span class="badge badge-pending">{{ $report->rescueClaims->count() }} {{ Str::plural('claim', $report->rescueClaims->count()) }}</span>
                </div>
            </div>

            <div style="padding:20px; background:#fafafa; display:flex; gap:24px; align-items:flex-start; border-bottom:1px solid #f0f0f0;">
                <img src="{{ $report->image ? asset('storage/'.$report->image) : asset('images/reportingPics/strayCat.jpg') }}"
                     style="width:140px; height:140px; object-fit:cover; border-radius:10px;">
                <div style="flex:1;">
                    <p style="margin:4px 0;">
                        <strong>Reported by:</strong> {{ $reporterName }}
                        <span style="font-size:11px; color:#999;">({{ $reporterKind }})</span>
                    </p>
                    <p style="margin:4px 0;"><strong>Animal:</strong> {{ ucfirst($report->animal_type) }}</p>
                    <p style="margin:4px 0;"><strong>Governorate:</strong> {{ $report->governorate }}</p>
                    <p style="margin:4px 0;"><strong>Location:</strong> {{ $report->location ?? '—' }}</p>
                    <p style="margin:4px 0;"><strong>Condition:</strong> {{ $report->condition ?? '—' }}</p>
                    <p style="margin:4px 0;"><strong>Reported:</strong> {{ $report->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <div style="padding:20px;">
                <h3 style="margin-bottom:14px; font-size:16px; color:#333;">
                    Rescue claims ({{ $report->rescueClaims->count() }}):
                </h3>

                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:18px;">
                    @foreach($report->rescueClaims as $claim)
                        <div style="border:1px solid #eee; border-radius:10px; overflow:hidden; background:white;">
                            <img src="{{ asset('storage/'.$claim->proof_image) }}"
                                 style="width:100%; height:200px; object-fit:cover; cursor:pointer;"
                                 onclick="openProofModal('{{ asset('storage/'.$claim->proof_image) }}')">

                            <div style="padding:14px;">
                                <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                                    <i class="fas fa-{{ $claim->user_id ? 'user' : 'building' }}" style="color:#ff784f;"></i>
                                    <strong>{{ $claim->claimerName() }}</strong>
                                    <span style="font-size:11px; color:#999;">({{ $claim->user_id ? 'User' : 'Shelter' }})</span>
                                </div>

                                <p style="font-size:12px; color:#888; margin-bottom:8px;">
                                    <i class="far fa-clock"></i>
                                    Claimed: {{ $claim->created_at->format('d M H:i') }}
                                </p>
                                <p style="font-size:12px; color:#888; margin-bottom:8px;">
                                    <i class="fas fa-upload"></i>
                                    Proof uploaded: {{ $claim->proof_uploaded_at?->format('d M H:i') ?? '—' }}
                                </p>

                                @if($claim->message)
                                    <div style="background:#f9f9f9; padding:10px; border-radius:6px; font-size:13px; margin-bottom:12px;">
                                        <strong>Message:</strong><br>
                                        {{ $claim->message }}
                                    </div>
                                @endif

                                <div style="display:flex; gap:6px;">
                                    <form method="POST" action="{{ route('admin.claims.approve', $claim) }}"
                                          style="flex:1;"
                                          onsubmit="return confirm('Approve this rescue? The report will be marked as resolved and other claims rejected.');">
                                        @csrf
                                        <button class="btn btn-success" style="width:100%;">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.claims.reject', $claim) }}"
                                          style="flex:1;"
                                          onsubmit="return confirm('Reject this claim?');">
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
            </div>
        </div>
    @endforeach
@endif

{{-- Proof image lightbox --}}
<div id="proofModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:1000; justify-content:center; align-items:center; padding:40px;"
     onclick="closeProofModal()">
    <img id="proofModalImg" src="" style="max-width:90%; max-height:90vh; border-radius:10px;">
</div>

<script>
    function openProofModal(src) {
        document.getElementById('proofModalImg').src = src;
        document.getElementById('proofModal').style.display = 'flex';
    }
    function closeProofModal() {
        document.getElementById('proofModal').style.display = 'none';
    }
</script>

@endsection