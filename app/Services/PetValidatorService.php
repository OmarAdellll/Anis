<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Calls the Python /api/validate endpoint to check that an uploaded
 * photo actually matches the animal type the user selected.
 *
 * If the Python service is down, validation is SKIPPED (returns accepted=true)
 * so that the AI being offline never blocks core app functionality.
 */
class PetValidatorService
{
    /**
     * @param  UploadedFile $image     The uploaded image from the form
     * @param  string       $expected  "cat" | "dog" | "other"
     * @return array  ['accepted' => bool, 'reason' => string, ...]
     */
    public function validate(UploadedFile $image, string $expected): array
    {
        try {
            $response = Http::timeout(config('services.ai_match.timeout', 30))
                ->withHeaders(['X-API-Key' => config('services.ai_match.key')])
                ->attach(
                    'image',
                    file_get_contents($image->getRealPath()),
                    $image->getClientOriginalName()
                )
                ->post(config('services.ai_match.url') . '/api/validate', [
                    'expected' => $expected,
                ]);
        } catch (\Throwable $e) {
            Log::warning('Pet validator service unreachable — skipping check', [
                'error' => $e->getMessage(),
            ]);
            return ['accepted' => true, 'skipped' => true, 'reason' => ''];
        }

        if (! $response->ok()) {
            Log::warning('Pet validator returned non-2xx — skipping check', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return ['accepted' => true, 'skipped' => true, 'reason' => ''];
        }

        return $response->json();
    }
}