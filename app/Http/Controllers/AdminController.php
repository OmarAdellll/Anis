<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shelter;
use App\Models\StrayReport;
use App\Models\AdoptionListing;
use App\Models\AdoptionRequest;
use App\Traits\HandlesFileCleanup;
use App\Models\RescueClaim;
use App\Models\Notification;

class AdminController extends Controller
{
    use HandlesFileCleanup;

   public function dashboard()
    {
        RescueClaim::purgeExpired();

        return view('admin.dashboard', [
            // Existing counts
            'totalUsers'            => User::where('role', 'user')->count(),
            'totalShelters'         => Shelter::count(),
            'totalReports'          => StrayReport::count(),
            'totalAdoptions'        => AdoptionListing::where('status', 'adopted')->count(),
            'pendingShelters'       => Shelter::where('status', 'pending')->count(),
            'pendingClaims'         => RescueClaim::where('status', 'pending')->whereNotNull('proof_image')->count(),

            // New counts
            'activeReports'         => StrayReport::whereIn('status', ['open', 'rescue_pending'])->count(),
            'resolvedReports'       => StrayReport::where('status', 'resolved')->count(),
            'availableListings'     => AdoptionListing::where('status', 'available')->count(),
            'pendingListings'       => AdoptionListing::where('status', 'pending_approval')->count(),
            'bannedUsers'           => User::where('status', 'banned')->count(),

            // Existing recent lists
            'recentUsers'           => User::where('role', 'user')->latest()->take(5)->get(),
            'recentReports'         => StrayReport::with(['user', 'shelter'])->latest()->take(5)->get(),
            'recentPendingShelters' => Shelter::where('status', 'pending')->latest()->take(5)->get(),
        ]);
    }

    public function users()
    {
        $users = User::with(['userPets', 'strayReports'])
                     ->where('role', 'user')
                     ->latest()->get();
        return view('admin.users', compact('users'));
    }

    public function banUser(User $user)
    {
        $user->update(['status' => 'banned']);
        return redirect()->route('admin.users')->with('success', 'User banned.');
    }

    public function unbanUser(User $user)
    {
        $user->update(['status' => 'active']);
        return redirect()->route('admin.users')->with('success', 'User unbanned.');
    }

   public function deleteUser(User $user)
    {
        // Clean user's profile image
        $this->deleteFile($user->profile_image);

        // Clean all user's pets' images
        foreach ($user->userPets as $pet) {
            $this->deleteFile($pet->profile_image);
        }

        // Clean all user's stray report images
        foreach ($user->strayReports as $report) {
            $this->deleteFile($report->image);
        }

        // Clean up notifications addressed to this user
        Notification::where('recipient_type', 'user')
            ->where('recipient_id', $user->id)
            ->delete();

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted.');
    }

    public function shelters()
    {
        $shelters = Shelter::with('pets')->latest()->get();
        return view('admin.shelters', compact('shelters'));
    }

   public function approveShelter(Shelter $shelter)
    {
        $shelter->update(['status' => 'approved']);

        Notification::send(
            'shelter',
            $shelter->id,
            'Shelter approved',
            'Your shelter account has been approved by the admin. You can now use all platform features.',
            route('home'),
            'fa-check-circle',
            'green'
        );

        return redirect()->route('admin.shelters')->with('success', 'Shelter approved.');
    }

   public function rejectShelter(Shelter $shelter)
    {
        $shelter->update(['status' => 'rejected']);

        Notification::send(
            'shelter',
            $shelter->id,
            'Shelter registration rejected',
            'Your shelter registration was rejected by the admin. Please contact support if you think this is a mistake.',
            null,
            'fa-times-circle',
            'red'
        );

        return redirect()->route('admin.shelters')->with('success', 'Shelter rejected.');
    }

    public function deleteShelter(Shelter $shelter)
    {
        // Clean shelter's logo
        $this->deleteFile($shelter->logo);

        // Clean all shelter's pets' images
        foreach ($shelter->pets as $pet) {
            $this->deleteFile($pet->profile_image);
        }

        // Clean all shelter's stray report images
        foreach ($shelter->strayReports as $report) {
            $this->deleteFile($report->image);
        }

        // Clean up notifications addressed to this shelter
        Notification::where('recipient_type', 'shelter')
            ->where('recipient_id', $shelter->id)
            ->delete();

        $shelter->delete();
        return redirect()->route('admin.shelters')->with('success', 'Shelter deleted.');
    }

    public function reports()
    {
        $reports = StrayReport::with(['user', 'shelter'])->latest()->get();
        return view('admin.reports', compact('reports'));
    }

    public function deleteReport(StrayReport $strayReport)
    {
        $this->deleteFile($strayReport->image);
        $strayReport->delete();
        return redirect()->route('admin.reports')->with('success', 'Report deleted.');
    }

    public function claims()
    {
        // Lazy-clean expired claims first
        RescueClaim::purgeExpired();

        // Show all pending claims that have uploaded proof, grouped by report
        $reportsWithClaims = StrayReport::with(['user', 'shelter', 'rescueClaims' => function ($q) {
                $q->where('status', 'pending')
                  ->whereNotNull('proof_image')
                  ->with(['user', 'shelter'])
                  ->latest();
            }])
            ->whereHas('rescueClaims', function ($q) {
                $q->where('status', 'pending')->whereNotNull('proof_image');
            })
            ->latest()
            ->get();

        return view('admin.claims', compact('reportsWithClaims'));
    }

  public function approveClaim(RescueClaim $rescueClaim)
    {
        if ($rescueClaim->status !== 'pending') {
            return back()->withErrors(['claim' => 'This claim is no longer pending.']);
        }

        if (! $rescueClaim->hasProof()) {
            return back()->withErrors(['claim' => 'Cannot approve a claim without proof.']);
        }

        $report = $rescueClaim->strayReport;

        // Approve this claim
        $rescueClaim->update(['status' => 'approved']);

        // Notify the approved claimer
        if ($rescueClaim->user_id) {
            Notification::send(
                'user', $rescueClaim->user_id,
                'Rescue approved 🎉',
                'Your rescue claim was approved by the admin. Thank you for helping!',
                route('myclaims'), 'fa-check-circle', 'green'
            );
        } elseif ($rescueClaim->shelter_id) {
            Notification::send(
                'shelter', $rescueClaim->shelter_id,
                'Rescue approved',
                'Your rescue claim was approved by the admin. Thank you for helping!',
                route('myclaims'), 'fa-check-circle', 'green'
            );
        }

        // Reject ALL other pending claims for the same report and notify each
        $rejected = RescueClaim::where('stray_report_id', $report->id)
            ->where('id', '!=', $rescueClaim->id)
            ->where('status', 'pending')
            ->get();

        foreach ($rejected as $other) {
            $other->update(['status' => 'rejected']);

            if ($other->user_id) {
                Notification::send(
                    'user', $other->user_id,
                    'Rescue claim closed',
                    'Another rescuer was approved for this stray report.',
                    route('myclaims'), 'fa-info-circle', 'gray'
                );
            } elseif ($other->shelter_id) {
                Notification::send(
                    'shelter', $other->shelter_id,
                    'Rescue claim closed',
                    'Another rescuer was approved for this stray report.',
                    route('myclaims'), 'fa-info-circle', 'gray'
                );
            }
        }

        // Mark the report as resolved
        $report->update(['status' => 'resolved']);

        return redirect()->route('admin.claims')->with('success', 'Rescue approved. Report marked as resolved.');
    }

   public function rejectClaim(RescueClaim $rescueClaim)
    {
        if ($rescueClaim->status !== 'pending') {
            return back()->withErrors(['claim' => 'This claim is no longer pending.']);
        }

        $rescueClaim->update(['status' => 'rejected']);

        // Notify the rejected claimer
        if ($rescueClaim->user_id) {
            Notification::send(
                'user', $rescueClaim->user_id,
                'Rescue claim rejected',
                'Your rescue claim was rejected by the admin. The proof may have been unclear.',
                route('myclaims'), 'fa-times-circle', 'red'
            );
        } elseif ($rescueClaim->shelter_id) {
            Notification::send(
                'shelter', $rescueClaim->shelter_id,
                'Rescue claim rejected',
                'Your rescue claim was rejected by the admin. The proof may have been unclear.',
                route('myclaims'), 'fa-times-circle', 'red'
            );
        }

        // If no other pending claims exist on this report, revert it to 'open'
        $report = $rescueClaim->strayReport;
        $stillPending = RescueClaim::where('stray_report_id', $report->id)
            ->where('status', 'pending')
            ->exists();

        if (! $stillPending && $report->status === 'rescue_pending') {
            $report->update(['status' => 'open']);
        }

        return redirect()->route('admin.claims')->with('success', 'Claim rejected.');
    }

    // ─── Adoption Listings moderation ──────────────────────────

    public function adoptionListings()
    {
        $pendingListings = AdoptionListing::with(['user', 'shelter'])
            ->where('status', 'pending_approval')
            ->latest()
            ->get();

        $otherListings = AdoptionListing::with(['user', 'shelter'])
            ->where('status', '!=', 'pending_approval')
            ->latest()
            ->take(100)
            ->get();

        return view('admin.adoption-listings', compact('pendingListings', 'otherListings'));
    }

  public function approveListing(AdoptionListing $adoptionListing)
    {
        if ($adoptionListing->status !== 'pending_approval') {
            return back()->withErrors(['listing' => 'This listing is not awaiting approval.']);
        }

        $adoptionListing->update(['status' => 'available']);

        // Notify the listing owner
        if ($adoptionListing->user_id) {
            Notification::send(
                'user', $adoptionListing->user_id,
                'Listing approved',
                "Your listing for {$adoptionListing->name} is now live on the adoption center.",
                route('adopt.mine'), 'fa-check-circle', 'green'
            );
        } elseif ($adoptionListing->shelter_id) {
            Notification::send(
                'shelter', $adoptionListing->shelter_id,
                'Listing approved 🎉',
                "Your listing for {$adoptionListing->name} is now live on the adoption center.",
                route('adopt.mine'), 'fa-check-circle', 'green'
            );
        }

        return redirect()->route('admin.adoption-listings')
            ->with('success', 'Listing approved and is now live.');
    }

    public function rejectListing(AdoptionListing $adoptionListing)
    {
        if ($adoptionListing->status !== 'pending_approval') {
            return back()->withErrors(['listing' => 'This listing is not awaiting approval.']);
        }

        $this->deleteFile($adoptionListing->image);

        $adoptionListing->update([
            'status' => 'rejected',
            'image'  => '',
        ]);

        // Notify the listing owner
        if ($adoptionListing->user_id) {
            Notification::send(
                'user', $adoptionListing->user_id,
                'Listing rejected',
                "Your listing for {$adoptionListing->name} was rejected by the admin.",
                route('adopt.mine'), 'fa-times-circle', 'red'
            );
        } elseif ($adoptionListing->shelter_id) {
            Notification::send(
                'shelter', $adoptionListing->shelter_id,
                'Listing rejected',
                "Your listing for {$adoptionListing->name} was rejected by the admin.",
                route('adopt.mine'), 'fa-times-circle', 'red'
            );
        }

        return redirect()->route('admin.adoption-listings')
            ->with('success', 'Listing rejected.');
    }

    public function deleteListing(AdoptionListing $adoptionListing)
    {
        $this->deleteFile($adoptionListing->image);
        $adoptionListing->delete();

        return redirect()->route('admin.adoption-listings')
            ->with('success', 'Listing deleted.');
    }

    // ─── Adoption Requests oversight ───────────────────────────

    public function adoptionRequests()
    {
        $requests = AdoptionRequest::with([
                'listing.user',
                'listing.shelter',
                'user',
                'shelter',
            ])
            ->latest()
            ->take(200)
            ->get();

        return view('admin.adoption-requests', compact('requests'));
    }

    public function deleteAdoptionRequest(AdoptionRequest $adoptionRequest)
    {
        $adoptionRequest->delete();

        return redirect()->route('admin.adoption-requests')
            ->with('success', 'Request deleted.');
    }
}