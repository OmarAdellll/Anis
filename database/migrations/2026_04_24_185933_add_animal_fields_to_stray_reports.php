<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stray_reports', function (Blueprint $table) {
            $table->enum('animal_type', ['dog', 'cat', 'other'])->after('type');
            $table->string('condition')->nullable()->after('animal_type');
            $table->string('governorate')->nullable()->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('stray_reports', function (Blueprint $table) {
            $table->dropColumn(['animal_type', 'condition', 'governorate']);
        });
    }
};