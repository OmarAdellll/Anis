<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stray_reports', function (Blueprint $table) {
            // Make user_id nullable so shelters can post reports without setting it
            $table->unsignedBigInteger('user_id')->nullable()->change();

            // Add shelter_id as a nullable FK with cascade delete
            $table->foreignId('shelter_id')
                ->nullable()
                ->after('user_id')
                ->constrained('shelters')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stray_reports', function (Blueprint $table) {
            $table->dropForeign(['shelter_id']);
            $table->dropColumn('shelter_id');

            // NOTE: reverting user_id to NOT NULL is omitted here because
            // any rows with user_id=NULL would block it. If you ever need
            // to roll this back, clean up such rows first.
        });
    }
};