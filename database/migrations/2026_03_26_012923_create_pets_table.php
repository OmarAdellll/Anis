<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shelter_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['dog', 'cat', 'bird', 'other']);
            $table->string('breed')->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->integer('age_months')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'adopted', 'pending'])->default('available');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pets'); }
};