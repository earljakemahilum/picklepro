<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournament_matches', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tournament_id');
            $table->foreign('tournament_id')->references('id')->on('tournaments')->onDelete('cascade');

            $table->unsignedBigInteger('round_id')->nullable();
            $table->foreign('round_id')->references('id')->on('rounds')->onDelete('cascade');

            $table->unsignedBigInteger('participant1_id')->nullable();
            $table->foreign('participant1_id')->references('id')->on('participants')->onDelete('set null');

            $table->unsignedBigInteger('participant2_id')->nullable();
            $table->foreign('participant2_id')->references('id')->on('participants')->onDelete('set null');

            $table->unsignedBigInteger('winner_id')->nullable();
            $table->foreign('winner_id')->references('id')->on('participants')->onDelete('set null');

            $table->unsignedTinyInteger('score1')->nullable();
            $table->unsignedTinyInteger('score2')->nullable();
            $table->unsignedTinyInteger('court_number')->nullable();

            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'bye'])->default('scheduled');
            $table->boolean('is_bye')->default(false);

            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['tournament_id', 'round_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_matches');
    }
};