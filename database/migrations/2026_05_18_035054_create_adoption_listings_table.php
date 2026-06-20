<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_listings', function (Blueprint $table) {
            $table->id();

            // Owner — exactly one of these will be set
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('shelter_id')
                ->nullable()
                ->constrained('shelters')
                ->cascadeOnDelete();

            // Animal info
            $table->string('name');
            $table->enum('animal_type', ['dog', 'cat', 'bird', 'other']);
            $table->string('breed')->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->unsignedSmallInteger('age_months')->nullable();
            $table->text('description')->nullable();
            $table->string('image');

            // Contact info — snapshot at time of listing, overridable
            $table->string('contact_phone');
            $table->string('contact_email');

            // Lifecycle
            $table->enum('status', [
                'pending_approval',
                'available',
                'adoption_in_progress',
                'adopted',
                'rejected',
            ])->default('pending_approval');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_listings');
    }
};