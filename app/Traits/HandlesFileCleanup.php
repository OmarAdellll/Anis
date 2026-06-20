<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait HandlesFileCleanup
{
    /**
     * Delete a file from the public storage disk if it exists
     * and is not an external URL (Google/Facebook avatars).
     */
    protected function deleteFile(?string $path): void
    {
        if (!$path) return;

        // Skip external URLs (Google/Facebook avatars etc.)
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}