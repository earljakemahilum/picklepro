<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\RoundController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\StandingController;
use App\Http\Controllers\FinalsBracketController;


// Landing page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Tournaments
Route::resource('tournaments', TournamentController::class);

// Nested under tournaments
Route::prefix('tournaments/{tournament}')->name('tournaments.')->group(function () {
     Route::get('print', [TournamentController::class, 'print'])->name('print');
      Route::post('generate-schedule', [RoundController::class, 'generateSchedule'])->name('generate-schedule');
      

    // Participants
    Route::get('participants', [ParticipantController::class, 'index'])->name('participants.index');
    Route::post('participants', [ParticipantController::class, 'store'])->name('participants.store');
    Route::put('participants/{participant}', [ParticipantController::class, 'update'])->name('participants.update');
    Route::delete('participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    // Rounds
    Route::post('rounds', [RoundController::class, 'store'])->name('rounds.store');
    Route::put('rounds/{round}', [RoundController::class, 'update'])->name('rounds.update');
    Route::delete('rounds/{round}', [RoundController::class, 'destroy'])->name('rounds.destroy');

    // Matches
    Route::get('matches', [MatchController::class, 'index'])->name('matches.index');
    Route::post('matches', [MatchController::class, 'store'])->name('matches.store');
    Route::put('matches/{match}/score', [MatchController::class, 'updateScore'])->name('matches.updateScore');
    Route::delete('matches/{match}', [MatchController::class, 'destroy'])->name('matches.destroy');

    // Standings
    Route::get('standings', [StandingController::class, 'index'])->name('standings.index');

    
    // Finals Brackets
    Route::get('brackets', [FinalsBracketController::class, 'index'])->name('brackets.index');
    Route::post('brackets', [FinalsBracketController::class, 'store'])->name('brackets.store');
    Route::post('brackets/auto-generate', [FinalsBracketController::class, 'autoGenerate'])->name('brackets.autoGenerate');
    Route::put('brackets/{bracket}/winner', [FinalsBracketController::class, 'updateWinner'])->name('brackets.updateWinner');
    Route::delete('brackets/{bracket}', [FinalsBracketController::class, 'destroy'])->name('brackets.destroy');
});