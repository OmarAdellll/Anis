<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin client for the Python AI matching microservice.
 * Centralizes HTTP calls so controllers stay clean.
 */
class PetMatchService
{
    /**
     * Fire-and-forget: ask Python to rebuild its index.
     * Returns true if the request was accepted, false on any failure.
     * Failures are logged but never thrown — caller doesn't need to care.
     */
    public function triggerRebuild(): bool
    {
        try {
            $response = Http::timeout(config('services.ai_match.rebuild_timeout', 2))
                ->withHeaders(['X-API-Key' => config('services.ai_match.key')])
                ->post(config('services.ai_match.url') . '/api/rebuild');

            if ($response->successful()) {
                Log::info('AI index rebuild triggered', [
                    'status' => $response->json('status'),
                ]);
                return true;
            }

            Log::warning('AI rebuild trigger returned non-2xx', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return false;
        } catch (\Throwable $e) {
            // Python service down? That's OK — log and move on.
            Log::warning('AI rebuild trigger failed (service unreachable)', [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Fetch the Python service's current status (for the admin dashboard).
     * Returns null if the service is unreachable.
     */
    public function getStatus(): ?array
    {
        try {
            $response = Http::timeout(3)
                ->get(config('services.ai_match.url') . '/api/status');

            return $response->successful() ? $response->json() : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}