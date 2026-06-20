<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['dog', 'cat', 'bird', 'other']);
            $table->string('breed')->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->integer('age_months')->nullable();
            $table->text('description')->nullable();
            $table->string('profile_image')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('user_pets'); }
};