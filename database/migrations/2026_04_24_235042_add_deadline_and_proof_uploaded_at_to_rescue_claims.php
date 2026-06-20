<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rescue_claims', function (Blueprint $table) {
            // Make proof_image nullable — it's uploaded AFTER claim creation
            $table->string('proof_image')->nullable()->change();

            // Add timing columns
            $table->timestamp('deadline')->nullable()->after('status');
            $table->timestamp('proof_uploaded_at')->nullable()->after('deadline');
        });
    }

    public function down(): void
    {
        Schema::table('rescue_claims', function (Blueprint $table) {
            $table->dropColumn(['deadline', 'proof_uploaded_at']);
            $table->string('proof_image')->nullable(false)->change();
        });
    }
};