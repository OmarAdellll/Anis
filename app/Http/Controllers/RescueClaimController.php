<?php

namespace App\Http\Controllers;

use App\Models\RescueClaim;
use App\Models\StrayReport;
use App\Models\Notification;
use App\Traits\HandlesFileCleanup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RescueClaimController extends Controller
{
    use HandlesFileCleanup;

    /**
     * User/shelter clicks "Rescue Now" on a report.
     * Creates a pending claim with a 2-hour deadline. No proof yet.
     */
    public function store(Request $request, StrayReport $strayReport)
    {
        // Clean expired claims first (lazy expiration)
        RescueClaim::purgeExpired();

        // Determine if claimer is a user or a shelter
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $userId && ! $shelterId) {
            abort(403);
        }

       // Owner cannot claim their own report (user OR shelter)
if (($userId && $strayReport->user_id === $userId)
    || ($shelterId && $strayReport->shelter_id === $shelterId)) {
    return back()->withErrors(['rescue' => 'You cannot rescue your own report.']);
}

        // Don't allow claims on resolved/closed reports
        if (in_array($strayReport->status, ['resolved', 'closed'])) {
            return back()->withErrors(['rescue' => 'This report is already resolved.']);
        }

        // Block if this user/shelter already has an ACTIVE pending claim on this report
        $existingActive = RescueClaim::where('stray_report_id', $strayReport->id)
            ->where('status', 'pending')
            ->where(function ($q) use ($userId, $shelterId) {
                if ($userId)    $q->orWhere('user_id', $userId);
                if ($shelterId) $q->orWhere('shelter_id', $shelterId);
            })
            ->exists();

        if ($existingActive) {
            return back()->withErrors(['rescue' => 'You already have an active rescue claim for this report.']);
        }

        // Create the claim
        RescueClaim::create([
            'stray_report_id' => $strayReport->id,
            'user_id'         => $userId,
            'shelter_id'      => $shelterId,
            'status'          => 'pending',
            'deadline'        => now()->addHours(2),
        ]);

        // Bump the report status to rescue_pending
        if ($strayReport->status === 'open') {
            $strayReport->update(['status' => 'rescue_pending']);
        }

        // Notify the report owner that someone is trying to rescue
        if ($strayReport->user_id) {
            Notification::send(
                'user', $strayReport->user_id,
                'Someone wants to rescue your reported animal',
                'A rescuer has 2 hours to upload proof.',
                route('report', ['mine' => 1]),
                'fa-hand-holding-heart', 'orange'
            );
        } elseif ($strayReport->shelter_id) {
            Notification::send(
                'shelter', $strayReport->shelter_id,
                'Someone wants to rescue your reported animal',
                'A rescuer has 2 hours to upload proof.',
                route('report', ['mine' => 1]),
                'fa-hand-holding-heart', 'orange'
            );
        }

        return redirect()->route('myclaims')->with('success', 'Rescue claim created! You have 2 hours to upload proof.');
    }

    /**
     * Show the current user's active claims (with countdowns).
     */
    public function myClaims()
    {
        // Clean expired before showing
        RescueClaim::purgeExpired();

        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $claims = RescueClaim::with('strayReport')
            ->where(function ($q) use ($userId, $shelterId) {
                if ($userId)    $q->orWhere('user_id', $userId);
                if ($shelterId) $q->orWhere('shelter_id', $shelterId);
            })
            ->latest()
            ->get();

        return view('myclaims', compact('claims'));
    }

    /**
     * Upload proof image for an existing pending claim.
     */
    public function uploadProof(Request $request, RescueClaim $rescueClaim)
    {
        // Authorization: must be the claimer
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $isOwner = ($userId && $rescueClaim->user_id === $userId)
                || ($shelterId && $rescueClaim->shelter_id === $shelterId);

        if (! $isOwner) {
            abort(403);
        }

        // Must still be pending and not past deadline
        if ($rescueClaim->status !== 'pending') {
            return back()->withErrors(['proof' => 'This claim is no longer pending.']);
        }

        if ($rescueClaim->isExpired()) {
            $rescueClaim->delete();
            return back()->withErrors(['proof' => 'Your claim has expired. Please create a new one.']);
        }

        $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,jpg,png,webp|max:4096',
            'message'     => 'nullable|string|max:1000',
        ]);

        $rescueClaim->update([
            'proof_image'       => $request->file('proof_image')->store('rescue_proofs', 'public'),
            'message'           => $request->message,
            'proof_uploaded_at' => now(),
        ]);

        return redirect()->route('myclaims')->with('success', 'Proof uploaded! Waiting for admin approval.');
    }

    /**
     * Cancel/delete own pending claim.
     */
    public function destroy(RescueClaim $rescueClaim)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $isOwner = ($userId && $rescueClaim->user_id === $userId)
                || ($shelterId && $rescueClaim->shelter_id === $shelterId);

        if (! $isOwner) {
            abort(403);
        }

        if ($rescueClaim->status !== 'pending') {
            return back()->withErrors(['rescue' => 'You can only cancel pending claims.']);
        }

        $report = $rescueClaim->strayReport;

        // Clean up proof image if uploaded
        $this->deleteFile($rescueClaim->proof_image);
        $rescueClaim->delete();

        // If no other pending claims exist, revert report status to open
        $otherPending = RescueClaim::where('stray_report_id', $report->id)
            ->where('status', 'pending')
            ->exists();

        if (! $otherPending && $report->status === 'rescue_pending') {
            $report->update(['status' => 'open']);
        }

        return back()->with('success', 'Rescue claim cancelled.');
    }
}