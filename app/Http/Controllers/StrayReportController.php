<?php

namespace App\Http\Controllers;

use App\Services\PetValidatorService;
use App\Models\StrayReport;
use App\Models\RescueClaim;
use App\Services\PetMatchService;
use App\Traits\HandlesFileCleanup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StrayReportController extends Controller
{
    use HandlesFileCleanup;

    public function index(Request $request)
    {
        // Lazy-clean expired rescue claims before loading
        RescueClaim::purgeExpired();

        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        // "Mine" mode: show only the logged-in viewer's own reports
        $mineMode = $request->boolean('mine');

        $query = StrayReport::with(['user', 'shelter'])->latest();

        if ($mineMode) {
            if ($userId) {
                $query->where('user_id', $userId);
            } elseif ($shelterId) {
                $query->where('shelter_id', $shelterId);
            } else {
                // Not logged in — show nothing in "mine" mode
                $query->whereRaw('1 = 0');
            }
        }

        $reports = $query->get();

        // Attach a flag to each report: does the current viewer have a pending claim on it?
        $reports->each(function ($report) use ($userId, $shelterId) {
            $report->viewerHasActiveClaim = RescueClaim::where('stray_report_id', $report->id)
                ->where('status', 'pending')
                ->where(function ($q) use ($userId, $shelterId) {
                    if ($userId)    $q->orWhere('user_id', $userId);
                    if ($shelterId) $q->orWhere('shelter_id', $shelterId);
                })
                ->exists();
        });

        return view('report', [
            'reports'  => $reports,
            'mineMode' => $mineMode,
        ]);
    }

    public function create()
    {
        return view('addreport');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'animal_type' => 'required|in:dog,cat,other',
            'condition'   => 'nullable|array',
            'condition.*' => 'string|in:Sick,Injured,Lost,Aggressive,Normal,Hydrophobic',
            'description' => 'nullable|string|max:2000',
            'location'    => 'nullable|string|max:255',
            'governorate' => 'required|string|max:100',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'image'       => 'required|image|mimes:jpeg,jpg,png,webp|max:4096',
        ]);

        // ── AI photo validation ────────────────────────────────────────
        // Verify the uploaded photo actually contains the selected animal.
        // Resilient: if the AI service is down, this returns accepted=true.
        $aiResult = app(PetValidatorService::class)->validate(
            $request->file('image'),
            $data['animal_type']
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

        // Detect which guard is posting (user OR shelter)
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $userId && ! $shelterId) {
            abort(403);
        }

        // Join the condition checkboxes into a comma-separated string
        $conditionString = !empty($data['condition']) ? implode(',', $data['condition']) : null;

        // Determine the `type` enum (lost/stray) from the condition
        $conditions = $data['condition'] ?? [];
        $type = in_array('Lost', $conditions) ? 'lost' : 'stray';

        // Auto-generate title
        $titleWord = 'Stray';
        if (in_array('Lost', $conditions)) {
            $titleWord = 'Lost';
        } else {
            $otherConditions = array_filter($conditions, fn($c) => $c !== 'Normal');
            if (!empty($otherConditions)) {
                $titleWord = reset($otherConditions);
            }
        }
        $title = $titleWord . ' ' . ucfirst($data['animal_type']) . ' in ' . $data['governorate'];

        // Store the image
        $imagePath = $request->file('image')->store('stray_reports', 'public');

        StrayReport::create([
            'user_id'     => $userId,      // null for shelters
            'shelter_id'  => $shelterId,   // null for users
            'title'       => $title,
            'description' => $data['description'] ?? null,
            'type'        => $type,
            'animal_type' => $data['animal_type'],
            'condition'   => $conditionString,
            'location'    => $data['location'] ?? null,
            'governorate' => $data['governorate'],
            'latitude'    => $data['latitude'] ?? null,
            'longitude'   => $data['longitude'] ?? null,
            'image'       => $imagePath,
            'status'      => 'open',
        ]);

        // Tell the AI service to refresh its index so this new report becomes searchable.
        // Fire-and-forget: errors are logged but never bubble up to the user.
        app(PetMatchService::class)->triggerRebuild();

        return redirect()->route('report')->with('success', 'Report submitted successfully!');
    }

    public function destroy(StrayReport $strayReport)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        // Owner check: user OR shelter, whichever created it
        $isOwner = ($userId && $strayReport->user_id === $userId)
                || ($shelterId && $strayReport->shelter_id === $shelterId);

        if (! $isOwner) {
            abort(403);
        }

       $this->deleteFile($strayReport->image);
        $strayReport->delete();

        // Refresh the AI index so the deleted report stops appearing in matches.
        app(PetMatchService::class)->triggerRebuild();

        return redirect()->route('report')->with('success', 'Report deleted.');
    }
}