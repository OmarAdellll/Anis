<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Drop dependent tables first (they have FKs pointing to posts)
        Schema::dropIfExists('comments');
        Schema::dropIfExists('reactions');
        Schema::dropIfExists('post_images');

        // 2. Drop old FKs on posts before renaming
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign('posts_user_id_foreign');
            $table->dropForeign('posts_pet_id_foreign');
        });

        // 3. Rename posts -> stray_reports
        Schema::rename('posts', 'stray_reports');

        // 4. Add single image column
        Schema::table('stray_reports', function (Blueprint $table) {
            $table->string('image')->nullable()->after('longitude');
        });

        // 5. Expand status enum to support rescue flow
        DB::statement("ALTER TABLE stray_reports MODIFY COLUMN status ENUM('open','rescue_pending','resolved','closed') NOT NULL DEFAULT 'open'");

        // 6. Re-add FKs with new names that match the new table name
        Schema::table('stray_reports', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pet_id')->references('id')->on('pets')->onDelete('set null');
        });

        // 7. Create rescue_claims table
        Schema::create('rescue_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stray_report_id')->constrained('stray_reports')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('shelter_id')->nullable()->constrained('shelters')->onDelete('cascade');
            $table->string('proof_image');
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rescue_claims');

        Schema::table('stray_reports', function (Blueprint $table) {
            $table->dropForeign('stray_reports_user_id_foreign');
            $table->dropForeign('stray_reports_pet_id_foreign');
            $table->dropColumn('image');
        });

        DB::statement("ALTER TABLE stray_reports MODIFY COLUMN status ENUM('open','resolved','closed') NOT NULL DEFAULT 'open'");

        Schema::rename('stray_reports', 'posts');

        Schema::table('posts', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pet_id')->references('id')->on('pets')->onDelete('set null');
        });

        Schema::create('post_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade');
            $table->string('image_path');
            $table->timestamps();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['like', 'helpful', 'sad']);
            $table->unique(['post_id', 'user_id']);
            $table->timestamps();
        });
    }
};