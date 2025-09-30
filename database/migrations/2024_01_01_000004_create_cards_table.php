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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('rfid_code')->unique();
            $table->enum('interaction_method', ['visual', 'auditory', 'tactile'])->default('visual');
            $table->json('translations'); // {es: {phrase: "Hola", audio: "path"}, en: {phrase: "Hello", audio: "path"}}
            $table->string('category')->nullable();
            $table->integer('difficulty_level')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
