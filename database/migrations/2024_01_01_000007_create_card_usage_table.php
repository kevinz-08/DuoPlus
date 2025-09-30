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
        Schema::create('card_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('card_id')->constrained()->onDelete('cascade');
            $table->string('interaction_method')->nullable();
            $table->string('language_used', 5)->nullable();
            $table->timestamp('used_at');
            $table->json('context_data')->nullable(); // Additional context about usage
            $table->timestamps();
            
            $table->index(['user_id', 'used_at']);
            $table->index(['card_id', 'used_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_usage');
    }
};
