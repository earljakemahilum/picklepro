<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::latest()->paginate(10);
        return view('tournaments.index', compact('tournaments'));
    }

    public function create()
    {
        return view('tournaments.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name'                   => 'required|string|max:255',
        'venue'                  => 'required|string|max:255',
        'start_date'             => 'required|date',
        'format'                 => 'required|in:singles,doubles',
        'number_of_courts'       => 'required|integer|min:1|max:20',
        'score_limit'            => 'required|integer|min:5|max:50',
        'advancing_teams_count'  => 'required|in:2,4,8',
        'finals_enabled'         => 'boolean',
        'notes'                  => 'nullable|string',
    ]);

    $validated['finals_enabled'] = $request->boolean('finals_enabled');
    $validated['status'] = 'upcoming';

    Tournament::create($validated);

    return redirect()->route('tournaments.index')
        ->with('success', 'Tournament created successfully!');
}

    public function show(Tournament $tournament)
{
    $tournament->load(['participants', 'rounds.matches.participant1', 'rounds.matches.participant2', 'rounds.matches.winner', 'standings.participant']);

    $upcomingMatches = $tournament->rounds()
        ->with(['matches' => fn($q) => $q->where('status', 'scheduled')->where('is_bye', false)
            ->with('participant1', 'participant2')])
        ->get()
        ->flatMap(fn($round) => $round->matches)
        ->take(5);

    $recentResults = $tournament->rounds()
        ->with(['matches' => fn($q) => $q->where('status', 'completed')
            ->with('participant1', 'participant2', 'winner')])
        ->get()
        ->flatMap(fn($round) => $round->matches)
        ->sortByDesc('completed_at')
        ->take(5);

    return view('tournaments.show', compact('tournament', 'upcomingMatches', 'recentResults'));
}

public function print(Tournament $tournament)
{
    $tournament->load(['participants', 'rounds.matches.participant1', 'rounds.matches.participant2', 'rounds.matches.winner', 'standings.participant']);
    return view('tournaments.print', compact('tournament'));
}


    public function edit(Tournament $tournament)
    {
        return view('tournaments.edit', compact('tournament'));
    }

   public function update(Request $request, Tournament $tournament)
{
    $validated = $request->validate([
        'name'                   => 'required|string|max:255',
        'venue'                  => 'required|string|max:255',
        'start_date'             => 'required|date',
        'format'                 => 'required|in:singles,doubles',
        'number_of_courts'       => 'required|integer|min:1|max:20',
        'score_limit'            => 'required|integer|min:5|max:50',
        'advancing_teams_count'  => 'required|in:2,4,8',
        'finals_enabled'         => 'boolean',
        'notes'                  => 'nullable|string',
    ]);

    $validated['finals_enabled'] = $request->boolean('finals_enabled');

    $tournament->update($validated);

    return redirect()->route('tournaments.show', $tournament)
        ->with('success', 'Tournament updated successfully!');
}

    public function destroy(Tournament $tournament)
    {
        $tournament->delete();

        return redirect()->route('tournaments.index')
            ->with('success', 'Tournament deleted successfully!');
    }
}
