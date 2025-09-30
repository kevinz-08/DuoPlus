<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('card_ids'); // Array of card IDs for this lesson
            $table->enum('type', ['daily', 'reinforcement', 'custom'])->default('daily');
            $table->integer('difficulty_level')->default(1);
            $table->integer('estimated_duration')->nullable(); // in minutes
            $table->json('instructions')->nullable(); // Instructions in different languages
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
