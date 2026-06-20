<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('match_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('pet_match_requests')->cascadeOnDelete();
            $table->string('matched_type');
            $table->unsignedBigInteger('matched_id');
            $table->float('confidence_score')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('match_results'); }
};