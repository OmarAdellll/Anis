<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Clean up any existing orphan pet_events rows before adding the FK,
        //    otherwise the constraint will fail to apply.
        DB::statement('
            DELETE FROM pet_events
            WHERE pet_id NOT IN (SELECT id FROM pets)
        ');

        // 2. Add the foreign key with cascade delete
        Schema::table('pet_events', function (Blueprint $table) {
            $table->foreign('pet_id')
                  ->references('id')
                  ->on('pets')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('pet_events', function (Blueprint $table) {
            $table->dropForeign(['pet_id']);
        });
    }
};