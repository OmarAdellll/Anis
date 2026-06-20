<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->string('status')->default('available')->change();
        });

        Schema::table('pets', function (Blueprint $table) {
            $table->dropForeign(['shelter_id']);
        });
        Schema::table('pets', function (Blueprint $table) {
            $table->unsignedBigInteger('shelter_id')->nullable()->change();
            $table->foreign('shelter_id')->references('id')->on('shelters')->cascadeOnDelete();
        });

        Schema::table('pets', function (Blueprint $table) {
            if (!Schema::hasColumn('pets', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('shelter_id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('pets', 'profile_image')) {
                $table->string('profile_image')->nullable();
            }
        });

        if (Schema::hasTable('pet_events') && !Schema::hasColumn('pet_events', 'pet_id')) {
            Schema::table('pet_events', function (Blueprint $table) {
                $table->unsignedBigInteger('pet_id')->nullable()->after('id');
            });
        }

        if (Schema::hasTable('user_pets')) {
            $userPets = DB::table('user_pets')->get();
            foreach ($userPets as $up) {
                $newId = DB::table('pets')->insertGetId([
                    'user_id'       => $up->user_id,
                    'shelter_id'    => null,
                    'name'          => $up->name,
                    'type'          => $up->type,
                    'breed'         => $up->breed ?? null,
                    'gender'        => $up->gender,
                    'age_months'    => $up->age_months ?? null,
                    'description'   => $up->description ?? null,
                    'profile_image' => $up->profile_image ?? null,
                    'status'        => 'owned',
                    'created_at'    => $up->created_at,
                    'updated_at'    => $up->updated_at,
                ]);

                DB::table('pet_events')
                    ->where('user_pet_id', $up->id)
                    ->update(['pet_id' => $newId]);
            }
        }

      if (Schema::hasColumn('pet_events', 'user_pet_id')) {
            Schema::table('pet_events', function (Blueprint $table) {
                try { $table->dropForeign(['user_pet_id']); } catch (\Throwable $e) {}
                $table->dropColumn('user_pet_id');
            });
        }

        // Drop any remaining foreign keys pointing to user_pets from other tables
        $fks = DB::select("
            SELECT TABLE_NAME, CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE REFERENCED_TABLE_NAME = 'user_pets'
              AND TABLE_SCHEMA = DATABASE()
        ");
        foreach ($fks as $fk) {
            DB::statement("ALTER TABLE `{$fk->TABLE_NAME}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
        }

        Schema::dropIfExists('user_pets');
    }

    public function down(): void
    {
        // irreversible
    }
};