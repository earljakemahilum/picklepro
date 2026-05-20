<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('games_played')->default(0);
            $table->unsignedSmallInteger('wins')->default(0);
            $table->unsignedSmallInteger('losses')->default(0);
            $table->unsignedSmallInteger('points_for')->default(0);
            $table->unsignedSmallInteger('points_against')->default(0);
            $table->smallInteger('point_differential')->default(0);
            $table->unsignedSmallInteger('total_score')->default(0); // points_for as primary ranking metric
            $table->unsignedTinyInteger('rank')->nullable();
            $table->boolean('advances_to_finals')->default(false);
            $table->timestamps();

            $table->unique(['tournament_id', 'participant_id']);
            $table->index(['tournament_id', 'rank']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standings');
    }
};