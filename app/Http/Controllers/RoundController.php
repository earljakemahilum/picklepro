<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Round;
use App\Models\TournamentMatch;
use Illuminate\Http\Request;
use App\Models\Standing;


class RoundController extends Controller
{
    public function store(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'round_number'   => 'required|integer|min:1',
            'name'           => 'nullable|string|max:255',
            'status'         => 'required|in:pending,ongoing,completed',
            'scheduled_date' => 'nullable|date',
        ]);

        $validated['tournament_id'] = $tournament->id;
        Round::create($validated);

        return redirect()->route('tournaments.matches.index', $tournament)
            ->with('success', 'Round created successfully!');
    }

    public function update(Request $request, Tournament $tournament, Round $round)
    {
        $validated = $request->validate([
            'round_number'   => 'required|integer|min:1',
            'name'           => 'nullable|string|max:255',
            'status'         => 'required|in:pending,ongoing,completed',
            'scheduled_date' => 'nullable|date',
        ]);

        $round->update($validated);

        return redirect()->route('tournaments.matches.index', $tournament)
            ->with('success', 'Round updated successfully!');
    }

    public function destroy(Tournament $tournament, Round $round)
    {
        $round->delete();

        return redirect()->route('tournaments.matches.index', $tournament)
            ->with('success', 'Round deleted successfully!');
    }

    public function generateSchedule(Tournament $tournament)
    {
        $participants = $tournament->participants()
            ->where('is_bye', false)
            ->pluck('id')
            ->toArray();

        $count = count($participants);

        if ($count < 2) {
            return redirect()->route('tournaments.show', $tournament)
                ->with('error', 'Need at least 2 participants to generate a schedule.');
        }

        // If odd number, add a BYE
        if ($count % 2 !== 0) {
            $participants[] = null; // null = BYE
            $count++;
        }

     // Delete existing rounds and matches
$tournament->rounds()->each(function ($round) {
    $round->matches()->delete();
});
$tournament->rounds()->delete();

// Reset all standings
$tournament->standings()->update([
    'games_played'       => 0,
    'wins'               => 0,
    'losses'             => 0,
    'points_for'         => 0,
    'points_against'     => 0,
    'point_differential' => 0,
    'total_score'        => 0,
    'rank'               => null,
]);

// Also reset finals brackets
$tournament->finalsBrackets()->delete();

        // Round-robin algorithm
        $rounds = $count - 1;
        $half   = $count / 2;

        $fixed = array_shift($participants); // fix first participant
        $rotating = $participants;

        for ($round = 0; $round < $rounds; $round++) {
            $roundModel = Round::create([
                'tournament_id' => $tournament->id,
                'round_number'  => $round + 1,
                'stage'         => 'round_robin',
                'status'        => 'pending',
            ]);

            $circle = array_merge([$fixed], $rotating);

            for ($i = 0; $i < $half; $i++) {
                $p1 = $circle[$i];
                $p2 = $circle[$count - 1 - $i];

                $isBye = is_null($p1) || is_null($p2);

                TournamentMatch::create([
                    'tournament_id'  => $tournament->id,
                    'round_id'       => $roundModel->id,
                    'participant1_id'=> $isBye ? ($p1 ?? $p2) : $p1,
                    'participant2_id'=> $isBye ? null : $p2,
                    'status'         => $isBye ? 'bye' : 'scheduled',
                    'is_bye'         => $isBye,
                    'court_number'   => ($i % $tournament->number_of_courts) + 1,
                ]);
            }

            // Rotate participants (keep first fixed)
            array_unshift($rotating, array_pop($rotating));
        }

        return redirect()->route('tournaments.show', $tournament)
            ->with('success', 'Schedule generated successfully! ' . $rounds . ' rounds created.');
    }
}