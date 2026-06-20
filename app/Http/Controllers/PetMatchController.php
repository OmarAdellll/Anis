<?php

namespace App\Http\Controllers;

use App\Services\PetMatchService;
use App\Models\StrayReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PetMatchController extends Controller
{
    /**
     * GET /find-pet
     * Shows the upload page.
     */
    public function index()
    {
        return view('pet-match.index');
    }

    /**
     * POST /find-pet/search
     * Receives an uploaded image + optional animal_type filter,
     * forwards image to Python ResNet matching service,
     * filters results by the user-selected animal type using the DB,
     * enriches with full DB data, returns JSON.
     */
    public function search(Request $request)
    {
        $request->validate([
            'image'       => 'required|image|mimes:jpeg,jpg,png,webp|max:4096',
            'animal_type' => 'nullable|in:dog,cat,other',
        ]);

        $userType = $request->input('animal_type'); // null = "Any"

        // 1. Send image to Python matching service
        try {
            $response = Http::timeout(config('services.ai_match.timeout', 30))
                ->withHeaders(['X-API-Key' => config('services.ai_match.key')])
                ->attach(
                    'image',
                    file_get_contents($request->file('image')->getRealPath()),
                    $request->file('image')->getClientOriginalName()
                )
                ->post(config('services.ai_match.url') . '/api/match');
        } catch (\Throwable $e) {
            Log::error('AI service unreachable', ['error' => $e->getMessage()]);
            return response()->json([
                'error' => 'The matching service is not available. Please try again later.',
            ], 503);
        }

        if (! $response->ok()) {
            Log::warning('AI service error', ['status' => $response->status(), 'body' => $response->body()]);
            return response()->json([
                'error' => 'The matching service returned an error.',
            ], 502);
        }

        $payload = $response->json();
        $rawResults = $payload['results'] ?? [];

        if (empty($rawResults)) {
            return response()->json([
                'results' => [],
                'filter_applied' => $userType,
                'message' => 'No reports are currently indexed. Ask an admin to rebuild the search index, or check back later.',
            ]);
        }

        // 2. Build DB query — filter by animal type when user requested one
        $ids = array_map(fn($r) => (int) $r['stray_report_id'], $rawResults);

        $query = StrayReport::with(['user', 'shelter'])
            ->whereIn('id', $ids)
            ->whereIn('status', ['open', 'rescue_pending']);

        if ($userType !== null) {
            $query->where('animal_type', $userType);
        }

        $reports = $query->get()->keyBy('id');

        // 3. Stitch AI similarity ranking with DB-enriched data
        $results = [];
        foreach ($rawResults as $r) {
            $report = $reports->get((int) $r['stray_report_id']);
            if (! $report) {
                continue;
            }
            $results[] = $this->formatReport($report, (float) $r['similarity']);
        }

        // 4. Friendly message when filter eliminates everything
        $message = null;
        if (empty($results) && $userType !== null) {
            $message = "No matching {$userType} reports are currently open. Try selecting 'Any' or check back later.";
        }

        return response()->json([
            'results'        => $results,
            'filter_applied' => $userType,
            'message'        => $message,
        ]);
    }
    /**
     * Pull the most confident cat/dog detection from a validator response.
     * Returns 'cat', 'dog', or null if YOLO didn't see either.
     */
    private function extractAnimalType(array $detection): ?string
    {
        $detections = $detection['all_detections'] ?? [];
        if (empty($detections)) {
            return null;
        }

        // Highest-confidence cat or dog
        $best = null;
        foreach ($detections as $d) {
            $animal = strtolower($d['animal'] ?? '');
            if (! in_array($animal, ['cat', 'dog'], true)) {
                continue;
            }
            if ($best === null || ($d['confidence'] ?? 0) > $best['confidence']) {
                $best = $d;
            }
        }

        return $best['animal'] ?? null;
    }



    
    /**
     * GET /admin/pet-match/status (admin only)
     * Returns JSON: Python service health + DB stats for the admin card.
     */
    public function status(PetMatchService $svc)
    {
        $py = $svc->getStatus();

        $eligibleCount = StrayReport::whereIn('status', ['open', 'rescue_pending'])
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->count();

        return response()->json([
            'service_up'      => $py !== null,
            'indexed_count'   => $py['indexed_count']   ?? null,
            'last_rebuild_at' => $py['last_rebuild_at'] ?? null,
            'is_rebuilding'   => $py['is_rebuilding']   ?? false,
            'eligible_count'  => $eligibleCount,
            'in_sync'         => $py !== null && (($py['indexed_count'] ?? -1) === $eligibleCount),
        ]);
    }

    /**
     * POST /admin/pet-match/rebuild (admin only)
     * Triggers an async rebuild on the Python side.
     */
    public function rebuild(PetMatchService $svc)
    {
        $ok = $svc->triggerRebuild();
        return response()->json([
            'ok' => $ok,
            'message' => $ok
                ? 'Rebuild started in the background.'
                : 'Could not reach the matching service. Check that the Python service is running.',
        ], $ok ? 200 : 503);
    }

    /**
     * Format one StrayReport + similarity score into the JSON shape
     * the frontend expects. Private helper, keeps search() readable.
     */
    private function formatReport(StrayReport $report, float $similarity): array
    {
        // Determine reporter name (could be user or shelter)
        $reporterName = $report->user?->name
            ?? $report->shelter?->name
            ?? 'Unknown';

        return [
            'id'           => $report->id,
            'title'        => $report->title,
            'animal_type'  => $report->animal_type,
            'condition'    => $report->condition,
            'description'  => $report->description,
            'governorate'  => $report->governorate,
            'location'     => $report->location,
            'image_url'    => $report->image ? asset('storage/' . $report->image) : null,
            'date'         => $report->created_at->format('d M Y'),
            'reporter'     => $reporterName,
            'status'       => $report->status,
            'similarity'   => round($similarity, 1),
        ];
    }
}