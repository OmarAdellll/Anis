<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Polymorphic-style recipient (user OR shelter, not both)
            $table->enum('recipient_type', ['user', 'shelter']);
            $table->unsignedBigInteger('recipient_id');

            $table->string('title');
            $table->text('body')->nullable();
            $table->string('link')->nullable();
            $table->string('icon')->nullable(); // FA icon class, e.g. "fa-check-circle"
            $table->string('color', 30)->default('orange'); // visual hint

            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // Indexes for fast lookups
            $table->index(['recipient_type', 'recipient_id', 'read_at']);
            $table->index(['recipient_type', 'recipient_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};