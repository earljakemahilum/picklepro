<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('venue')->nullable();
            $table->text('notes')->nullable();
            $table->date('start_date');
            $table->enum('status', ['upcoming', 'ongoing', 'completed', 'finals', 'round_robin_complete'])->default('upcoming');
            $table->enum('format', ['singles', 'doubles'])->default('singles');
            $table->unsignedTinyInteger('number_of_courts')->default(2);
            $table->unsignedTinyInteger('score_limit')->default(15);
            $table->unsignedTinyInteger('advancing_teams_count')->default(4);
            $table->boolean('finals_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};