<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('adoptions');
    }

    public function down(): void
    {
        // Re-creating the old table on rollback is intentionally not implemented.
        // If you ever need to roll back to before this cleanup, restore from your DB backup.
    }
};