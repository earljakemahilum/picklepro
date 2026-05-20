<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // Team name or player name
            $table->string('player1_name'); // Primary player
            $table->string('player2_name')->nullable(); // Partner for doubles
            $table->string('contact')->nullable();
            $table->unsignedTinyInteger('seed')->nullable();
            $table->boolean('is_bye')->default(false);
            $table->timestamps();

            $table->index('tournament_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};