<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finals_brackets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tournament_id')
                ->constrained()
                ->cascadeOnDelete();

            // ✅ Fixed: was constrained('matches'), table is tournament_matches
            $table->foreignId('match_id')
                ->nullable()
                ->constrained('tournament_matches')
                ->nullOnDelete();

            $table->enum('stage', ['quarterfinals', 'semifinals', 'third_place', 'finals']);
            $table->unsignedTinyInteger('seed1')->nullable();
            $table->unsignedTinyInteger('seed2')->nullable();

            $table->foreignId('participant1_id')
                ->nullable()
                ->constrained('participants')
                ->nullOnDelete();

            $table->foreignId('participant2_id')
                ->nullable()
                ->constrained('participants')
                ->nullOnDelete();

            $table->foreignId('winner_id')
                ->nullable()
                ->constrained('participants')
                ->nullOnDelete();

            $table->enum('status', ['pending', 'ready', 'in_progress', 'completed'])->default('pending');
            $table->unsignedTinyInteger('bracket_position')->default(1);

            $table->timestamps();

            $table->index(['tournament_id', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finals_brackets');
    }
};