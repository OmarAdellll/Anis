<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_requests', function (Blueprint $table) {
            $table->id();

            // Which listing this request is for
            $table->foreignId('adoption_listing_id')
                ->constrained('adoption_listings')
                ->cascadeOnDelete();

            // Requester — exactly one of these will be set
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('shelter_id')
                ->nullable()
                ->constrained('shelters')
                ->cascadeOnDelete();

            // Why they want to adopt
            $table->text('message');

            // Status
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_requests');
    }
};