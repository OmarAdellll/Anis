<?php

namespace App\Http\Controllers;

use App\Services\PetValidatorService;
use App\Models\AdoptionListing;
use App\Traits\HandlesFileCleanup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptionListingController extends Controller
{
    use HandlesFileCleanup;



    /**
     * "My Listings" — listings the current user/shelter posted,
     * with all their pending requests loaded for inline approve/reject.
     */
    public function myListings()
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $userId && ! $shelterId) {
            abort(403);
        }

        $query = AdoptionListing::with([
            'pendingRequests.user',
            'pendingRequests.shelter',
            'approvedRequest.user',
            'approvedRequest.shelter',
        ]);

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('shelter_id', $shelterId);
        }

        $listings = $query->latest()->get();

        return view('adoption.mylistings', compact('listings'));
    }

   /**
     * Public adoption center — shows approved listings only.
     * Hides listings from banned users.
     */
    public function index(Request $request)
    {
        $listings = AdoptionListing::with(['user', 'shelter'])
            ->whereIn('status', ['available', 'adoption_in_progress'])
            ->where(function ($q) {
                // Shelter listings: always show
                // User listings: only show if the user isn't banned
                $q->whereNotNull('shelter_id')
                  ->orWhereHas('user', function ($u) {
                      $u->where('status', '!=', 'banned');
                  });
            })
            ->latest()
            ->get();

        return view('adopt', [
            'listings' => $listings,
            'mineMode' => false, // kept for view compatibility, always false now
        ]);
    }

    /**
     * Show the "Add Listing" form.
     */
    public function create()
    {
        // Pre-fill contact info from the authenticated profile
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $defaultPhone = '';
        $defaultEmail = '';

        if ($userId) {
            $u = Auth::guard('web')->user();
            $defaultPhone = $u->phone ?? '';
            $defaultEmail = $u->email ?? '';
        } elseif ($shelterId) {
            $s = Auth::guard('shelter')->user();
            $defaultPhone = $s->phone ?? '';
            $defaultEmail = $s->email ?? '';
        }

        return view('adoption.add', compact('defaultPhone', 'defaultEmail'));
    }

    /**
     * Store a new adoption listing.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'animal_type'   => 'required|in:dog,cat,bird,other',
            'breed'         => 'nullable|string|max:100',
            'gender'        => 'required|in:male,female',
            'age_months'    => 'nullable|integer|min:0|max:600',
            'description'   => 'nullable|string|max:2000',
            'image'         => 'required|image|mimes:jpeg,jpg,png,webp|max:4096',
            'contact_phone' => 'required|string|max:30',
            'contact_email' => 'required|email|max:150',
        ]);

        // ── AI photo validation ────────────────────────────────────────
        // Map listing's animal_type ('dog'|'cat'|'bird'|'other') to
        // validator's vocabulary ('cat'|'dog'|'other'). Bird and Other
        // both mean "the photo must NOT contain a cat or dog".
        $expectedForAi = match ($data['animal_type']) {
            'dog'   => 'dog',
            'cat'   => 'cat',
            default => 'other',   // covers bird + other
        };

        $aiResult = app(PetValidatorService::class)->validate(
            $request->file('image'),
            $expectedForAi
        );
        if (! ($aiResult['accepted'] ?? true)) {
            return back()
                ->withInput($request->except('image'))
                ->withErrors([
                    'image' => $aiResult['reason']
                        ?? 'The uploaded photo does not match the selected animal type. Please upload a clearer photo.',
                ]);
        }
        // ───────────────────────────────────────────────────────────────

        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $userId && ! $shelterId) {
            abort(403);
        }

        $imagePath = $request->file('image')->store('adoption_listings', 'public');

        AdoptionListing::create([
            'user_id'       => $userId,
            'shelter_id'    => $shelterId,
            'name'          => $data['name'],
            'animal_type'   => $data['animal_type'],
            'breed'         => $data['breed'] ?? null,
            'gender'        => $data['gender'],
            'age_months'    => $data['age_months'] ?? null,
            'description'   => $data['description'] ?? null,
            'image'         => $imagePath,
            'contact_phone' => $data['contact_phone'],
            'contact_email' => $data['contact_email'],
            'status'        => 'pending_approval',
        ]);

        return redirect()->route('adopt.mine')
            ->with('success', 'Your listing was submitted for admin approval.');
    }

    /**
     * Public detail page for a single approved listing.
     */
    public function show(AdoptionListing $adoptionListing)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $isOwner = $adoptionListing->isOwnedBy($userId, $shelterId);

        // Non-owners can only see publicly visible listings
        if (! $isOwner && ! $adoptionListing->isPubliclyVisible()) {
            abort(404);
        }

        // Has the current viewer already requested this listing?
        $viewerHasPendingRequest = false;
        if (! $isOwner) {
            $viewerHasPendingRequest = $adoptionListing->requests()
                ->where('status', 'pending')
                ->where(function ($q) use ($userId, $shelterId) {
                    if ($userId)    $q->orWhere('user_id', $userId);
                    if ($shelterId) $q->orWhere('shelter_id', $shelterId);
                })
                ->exists();
        }

        return view('adoption.show', [
            'listing'                 => $adoptionListing,
            'isOwner'                 => $isOwner,
            'viewerHasPendingRequest' => $viewerHasPendingRequest,
        ]);
    }

    /**
     * Delete own listing (cascades all requests).
     */
    public function destroy(AdoptionListing $adoptionListing)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $adoptionListing->isOwnedBy($userId, $shelterId)) {
            abort(403);
        }

        $this->deleteFile($adoptionListing->image);
        $adoptionListing->delete();

        return redirect()->route('adopt.mine')
            ->with('success', 'Listing deleted.');
    }

    /**
     * Owner marks their own listing as fully adopted (handoff done).
     */
    public function markAdopted(AdoptionListing $adoptionListing)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $adoptionListing->isOwnedBy($userId, $shelterId)) {
            abort(403);
        }

        if ($adoptionListing->status !== 'adoption_in_progress') {
            return back()->withErrors([
                'listing' => 'You can only mark a listing as adopted once a request has been approved.',
            ]);
        }

        $adoptionListing->update(['status' => 'adopted']);

        return back()->with('success', 'Listing marked as adopted.');
    }
}