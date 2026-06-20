<?php

namespace App\Http\Controllers;

use App\Models\AdoptionListing;
use App\Models\AdoptionRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AdoptionRequestController extends Controller
{
    /**
     * A user/shelter submits a request to adopt a listing.
     */
    public function store(Request $request, AdoptionListing $adoptionListing)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $userId && ! $shelterId) {
            abort(403);
        }

        // Listing must be publicly visible (approved + not banned owner)
        if (! $adoptionListing->isPubliclyVisible()) {
            return back()->withErrors([
                'request' => 'This listing is no longer accepting requests.',
            ]);
        }

        // Cannot request your own listing
        if ($adoptionListing->isOwnedBy($userId, $shelterId)) {
            return back()->withErrors([
                'request' => 'You cannot adopt your own listing.',
            ]);
        }

        // Cannot request a listing that's already in progress (locked from new requests)
        if ($adoptionListing->status === 'adoption_in_progress') {
            return back()->withErrors([
                'request' => 'This listing already has an approved adopter.',
            ]);
        }

        // Block duplicate pending requests from the same requester
        $alreadyPending = AdoptionRequest::where('adoption_listing_id', $adoptionListing->id)
            ->where('status', 'pending')
            ->where(function ($q) use ($userId, $shelterId) {
                if ($userId)    $q->orWhere('user_id', $userId);
                if ($shelterId) $q->orWhere('shelter_id', $shelterId);
            })
            ->exists();

        if ($alreadyPending) {
            return back()->withErrors([
                'request' => 'You already have a pending request for this listing.',
            ]);
        }

        $data = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

       AdoptionRequest::create([
            'adoption_listing_id' => $adoptionListing->id,
            'user_id'             => $userId,
            'shelter_id'          => $shelterId,
            'message'             => $data['message'],
            'status'              => 'pending',
        ]);

        // Notify the listing owner that someone wants to adopt
        if ($adoptionListing->user_id) {
            Notification::send(
                'user', $adoptionListing->user_id,
                'New adoption request 🐾',
                "Someone wants to adopt {$adoptionListing->name}.",
                route('adopt.mine'),
                'fa-paper-plane', 'orange'
            );
        } elseif ($adoptionListing->shelter_id) {
            Notification::send(
                'shelter', $adoptionListing->shelter_id,
                'New adoption request 🐾',
                "Someone wants to adopt {$adoptionListing->name}.",
                route('adopt.mine'),
                'fa-paper-plane', 'orange'
            );
        }

        return redirect()->route('adopt.requests.mine')
            ->with('success', 'Adoption request submitted. The owner will review it.');
    }

    /**
     * The current user/shelter's outgoing adoption requests.
     */
    public function myRequests()
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $requests = AdoptionRequest::with(['listing.user', 'listing.shelter'])
            ->where(function ($q) use ($userId, $shelterId) {
                if ($userId)    $q->orWhere('user_id', $userId);
                if ($shelterId) $q->orWhere('shelter_id', $shelterId);
            })
            ->latest()
            ->get();

        return view('adoption.myrequests', compact('requests'));
    }

    /**
     * Listing owner approves a request.
     * Per design: "last one wins" — previously approved requests flip to rejected.
     */
    public function approve(AdoptionRequest $adoptionRequest)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $listing = $adoptionRequest->listing;

        // Only the listing owner can approve
        if (! $listing || ! $listing->isOwnedBy($userId, $shelterId)) {
            abort(403);
        }

        if ($adoptionRequest->status !== 'pending') {
            return back()->withErrors(['request' => 'This request is no longer pending.']);
        }

        if ($listing->status === 'adopted') {
            return back()->withErrors(['request' => 'This listing has already been completed.']);
        }

       // Reject any previously approved request on the same listing (last one wins)
        $oldApproved = AdoptionRequest::where('adoption_listing_id', $listing->id)
            ->where('id', '!=', $adoptionRequest->id)
            ->where('status', 'approved')
            ->get();

        foreach ($oldApproved as $old) {
            $old->update([
                'status'      => 'rejected',
                'reviewed_at' => now(),
            ]);

            if ($old->user_id) {
                Notification::send(
                    'user', $old->user_id,
                    'Adoption request closed',
                    "The owner chose another adopter for {$listing->name}.",
                    route('adopt.requests.mine'), 'fa-info-circle', 'gray'
                );
            } elseif ($old->shelter_id) {
                Notification::send(
                    'shelter', $old->shelter_id,
                    'Adoption request closed',
                    "The owner chose another adopter for {$listing->name}.",
                    route('adopt.requests.mine'), 'fa-info-circle', 'gray'
                );
            }
        }

        // Approve this one
        $adoptionRequest->update([
            'status'      => 'approved',
            'reviewed_at' => now(),
        ]);

        // Notify the approved requester
        if ($adoptionRequest->user_id) {
            Notification::send(
                'user', $adoptionRequest->user_id,
                'Adoption request approved 🎉',
                "Your request to adopt {$listing->name} was approved! Contact info is now shared.",
                route('adopt.requests.mine'), 'fa-check-circle', 'green'
            );
        } elseif ($adoptionRequest->shelter_id) {
            Notification::send(
                'shelter', $adoptionRequest->shelter_id,
                'Adoption request approved 🎉',
                "Your request to adopt {$listing->name} was approved! Contact info is now shared.",
                route('adopt.requests.mine'), 'fa-check-circle', 'green'
            );
        }

        // Move the listing into adoption_in_progress (locked from new requests, contacts shared)
        $listing->update(['status' => 'adoption_in_progress']);

        return back()->with('success', 'Request approved. Contact info is now shared.');
    }

    /**
     * Listing owner rejects a request.
     */
    public function reject(AdoptionRequest $adoptionRequest)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $listing = $adoptionRequest->listing;

        if (! $listing || ! $listing->isOwnedBy($userId, $shelterId)) {
            abort(403);
        }

        if ($adoptionRequest->status !== 'pending') {
            return back()->withErrors(['request' => 'This request is no longer pending.']);
        }

      $adoptionRequest->update([
            'status'      => 'rejected',
            'reviewed_at' => now(),
        ]);

        // Notify the rejected requester
        if ($adoptionRequest->user_id) {
            Notification::send(
                'user', $adoptionRequest->user_id,
                'Adoption request rejected',
                "Your request to adopt {$listing->name} was rejected by the owner.",
                route('adopt.requests.mine'), 'fa-times-circle', 'red'
            );
        } elseif ($adoptionRequest->shelter_id) {
            Notification::send(
                'shelter', $adoptionRequest->shelter_id,
                'Adoption request rejected',
                "Your request to adopt {$listing->name} was rejected by the owner.",
                route('adopt.requests.mine'), 'fa-times-circle', 'red'
            );
        }

        return back()->with('success', 'Request rejected.');
    }

    /**
     * The requester cancels their own pending request.
     */
    public function destroy(AdoptionRequest $adoptionRequest)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $adoptionRequest->isMadeBy($userId, $shelterId)) {
            abort(403);
        }

        if ($adoptionRequest->status !== 'pending') {
            return back()->withErrors([
                'request' => 'You can only cancel pending requests.',
            ]);
        }

        $adoptionRequest->delete();

        return back()->with('success', 'Request cancelled.');
    }
}