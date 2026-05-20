<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\FinalsBracket;
use App\Models\TournamentMatch;
use Illuminate\Http\Request;

class FinalsBracketController extends Controller
{
   public function index(Tournament $tournament)
{
    $brackets = $tournament->finalsBrackets()
        ->with('participant1', 'participant2', 'winner')
        ->orderBy('bracket_position')
        ->get()
        ->groupBy('stage');

    $participants = $tournament->participants()
        ->orderBy('name')
        ->get();

    return view('brackets.index', compact('tournament', 'brackets', 'participants'));
}

   public function store(Request $request, Tournament $tournament)
{
    $validated = $request->validate([
        'stage'           => 'required|in:quarterfinals,semifinals,third_place,finals',
        'bracket_position'=> 'required|integer|min:1',
        'participant1_id' => 'nullable|exists:participants,id',
        'participant2_id' => 'nullable|exists:participants,id',
    ]);

    $validated['tournament_id'] = $tournament->id;
    FinalsBracket::create($validated);

    return redirect()->route('tournaments.brackets.index', $tournament)
        ->with('success', 'Bracket slot created successfully!');
}


public function autoGenerate(Tournament $tournament)
{
   $standings = $tournament->standings()
    ->with('participant')
    ->orderBy('points_for', 'desc')
    ->orderBy('wins', 'desc')
    ->orderBy('point_differential', 'desc')
    ->take(3)
    ->get();

    if ($standings->count() < 3) {
        return redirect()->route('tournaments.brackets.index', $tournament)
            ->with('error', 'Need at least 3 teams in standings to generate bracket.');
    }

    // Delete existing brackets
    $tournament->finalsBrackets()->delete();

    $first  = $standings[0]->participant;
    $second = $standings[1]->participant;
    $third  = $standings[2]->participant;

    // Semifinals: 2nd vs 3rd
    FinalsBracket::create([
        'tournament_id'    => $tournament->id,
        'stage'            => 'semifinals',
        'bracket_position' => 1,
        'seed1'            => 2,
        'seed2'            => 3,
        'participant1_id'  => $second->id,
        'participant2_id'  => $third->id,
        'status'           => 'ready',
    ]);

    // Third place placeholder
    FinalsBracket::create([
        'tournament_id'    => $tournament->id,
        'stage'            => 'third_place',
        'bracket_position' => 1,
        'status'           => 'pending',
    ]);

    // Finals: Top 1 vs Semifinals winner (TBD)
    FinalsBracket::create([
        'tournament_id'    => $tournament->id,
        'stage'            => 'finals',
        'bracket_position' => 1,
        'seed1'            => 1,
        'participant1_id'  => $first->id,  // Top 1 already set
        'participant2_id'  => null,         // Semifinals winner TBD
        'status'           => 'pending',
    ]);

    return redirect()->route('tournaments.brackets.index', $tournament)
        ->with('success', 'Bracket generated! Top 1 advances to Finals, Top 2 vs Top 3 in Semifinals.');
}

  public function updateWinner(Request $request, Tournament $tournament, FinalsBracket $bracket)
{
    $validated = $request->validate([
        'winner_id' => 'required|exists:participants,id',
        'score1'    => 'nullable|integer|min:0',
        'score2'    => 'nullable|integer|min:0',
    ]);

    $loserId = $bracket->participant1_id === $validated['winner_id']
        ? $bracket->participant2_id
        : $bracket->participant1_id;

    $bracket->update([
        'winner_id' => $validated['winner_id'],
        'score1'    => $validated['score1'] ?? null,
        'score2'    => $validated['score2'] ?? null,
        'status'    => 'completed',
    ]);

    // If semifinal completed, populate finals and third place
    if ($bracket->stage === 'semifinals') {
        $finals = $tournament->finalsBrackets()
            ->where('stage', 'finals')
            ->first();

        if ($finals) {
            $finals->update([
                'participant2_id' => $validated['winner_id'],
                'status'          => 'ready',
            ]);
        }

        $thirdPlace = $tournament->finalsBrackets()
            ->where('stage', 'third_place')
            ->first();

        if ($thirdPlace && $loserId) {
            $fourth = $tournament->standings()
                ->orderBy('total_score', 'desc')
                ->orderBy('wins', 'desc')
                ->orderBy('point_differential', 'desc')
                ->skip(3)->take(1)->first();

            $thirdPlace->update([
                'participant1_id' => $loserId,
                'participant2_id' => $fourth?->participant_id,
                'status'          => 'ready',
            ]);
        }
    }

    return redirect()->route('tournaments.brackets.index', $tournament)
        ->with('success', 'Score saved and bracket advanced!');
}

public function destroy(Tournament $tournament, FinalsBracket $bracket)
{
    $bracket->delete();

    return redirect()->route('tournaments.brackets.index', $tournament)
        ->with('success', 'Bracket slot deleted successfully!');
}
}
