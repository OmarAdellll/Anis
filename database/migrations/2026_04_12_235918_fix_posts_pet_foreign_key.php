<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Drop any remaining FK on user_pet_id if present
        $fks = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_NAME = 'posts'
              AND COLUMN_NAME = 'user_pet_id'
              AND REFERENCED_TABLE_NAME IS NOT NULL
              AND TABLE_SCHEMA = DATABASE()
        ");
        foreach ($fks as $fk) {
            DB::statement("ALTER TABLE `posts` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
        }

        // Rename the column
        Schema::table('posts', function (Blueprint $table) {
            $table->renameColumn('user_pet_id', 'pet_id');
        });

        // Add the new FK pointing at pets
        Schema::table('posts', function (Blueprint $table) {
            $table->foreign('pet_id')->references('id')->on('pets')->nullOnDelete();
        });
    }

    public function down(): void
    {
        // irreversible
    }
};