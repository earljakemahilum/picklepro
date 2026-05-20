<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\Round;
use App\Models\Standing;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Tournament $tournament)
    {
        $rounds       = $tournament->rounds()->with('matches.participant1', 'matches.participant2', 'matches.winner')->orderBy('round_number')->get();
        $participants = $tournament->participants()->orderBy('name')->get();

        return view('matches.index', compact('tournament', 'rounds', 'participants'));
    }

    public function store(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'round_id'        => 'required|exists:rounds,id',
            'participant1_id' => 'required|exists:participants,id',
            'participant2_id' => 'required|exists:participants,id|different:participant1_id',
            'scheduled_at'    => 'nullable|date',
            'court'           => 'nullable|string|max:255',
            'notes'           => 'nullable|string',
        ]);

        $validated['tournament_id'] = $tournament->id;
        TournamentMatch::create($validated);

        return redirect()->route('tournaments.matches.index', $tournament)
            ->with('success', 'Match scheduled successfully!');
    }

  public function updateScore(Request $request, Tournament $tournament, TournamentMatch $match)
{
    $validated = $request->validate([
        'score1' => 'required|integer|min:0',
        'score2' => 'required|integer|min:0',
        'status' => 'required|in:scheduled,in_progress,completed,bye',
    ]);

    // Determine winner
    if ($validated['status'] === 'completed') {
        if ($validated['score1'] > $validated['score2']) {
            $validated['winner_id'] = $match->participant1_id;
        } elseif ($validated['score2'] > $validated['score1']) {
            $validated['winner_id'] = $match->participant2_id;
        } else {
            $validated['winner_id'] = null;
        }
    } else {
        $validated['winner_id'] = null;
    }

    $match->update($validated);

    // Recalculate all standings from scratch
    $this->recalculateStandings($tournament);

    if ($tournament->status === 'upcoming') {
        $tournament->update(['status' => 'ongoing']);
    }

    return redirect()->route('tournaments.matches.index', $tournament)
        ->with('success', 'Score updated successfully!')
        ->withFragment('round-' . $match->round_id);
}

    public function destroy(Tournament $tournament, TournamentMatch $match)
    {
        $match->delete();

        return redirect()->route('tournaments.matches.index', $tournament)
            ->with('success', 'Match deleted successfully!');
    }

   private function recalculateStandings(Tournament $tournament)
{
    // Get all completed matches for this tournament
    $matches = TournamentMatch::where('tournament_id', $tournament->id)
        ->where('status', 'completed')
        ->where('is_bye', false)
        ->get();

    // Reset all standings to zero
    Standing::where('tournament_id', $tournament->id)->update([
        'games_played'       => 0,
        'wins'               => 0,
        'losses'             => 0,
        'points_for'         => 0,
        'points_against'     => 0,
        'point_differential' => 0,
        'total_score'        => 0,
    ]);

    // Recalculate from all completed matches
    foreach ($matches as $match) {
        $standing1 = Standing::firstOrCreate([
            'tournament_id'  => $tournament->id,
            'participant_id' => $match->participant1_id,
        ]);

        $standing2 = Standing::firstOrCreate([
            'tournament_id'  => $tournament->id,
            'participant_id' => $match->participant2_id,
        ]);

        $standing1->games_played   += 1;
        $standing2->games_played   += 1;
        $standing1->points_for     += $match->score1;
        $standing1->points_against += $match->score2;
        $standing2->points_for     += $match->score2;
        $standing2->points_against += $match->score1;

        if ($match->winner_id === $match->participant1_id) {
            $standing1->wins        += 1;
            $standing1->total_score += 2;
            $standing2->losses      += 1;
        } elseif ($match->winner_id === $match->participant2_id) {
            $standing2->wins        += 1;
            $standing2->total_score += 2;
            $standing1->losses      += 1;
        }

        $standing1->point_differential = $standing1->points_for - $standing1->points_against;
        $standing2->point_differential = $standing2->points_for - $standing2->points_against;

        $standing1->save();
        $standing2->save();
    }
}
}
