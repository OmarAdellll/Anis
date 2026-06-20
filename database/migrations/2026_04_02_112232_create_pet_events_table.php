<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('pet_events', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_pet_id')->constrained('user_pets')->onDelete('cascade');
        $table->string('title');
        $table->text('description')->nullable();
        $table->dateTime('event_date');
        $table->boolean('is_done')->default(false);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pet_events');
}
};
