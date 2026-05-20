<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Participant;
use App\Models\Standing;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index(Tournament $tournament)
    {
        $participants = $tournament->participants()->orderBy('seed')->get();
      return view('participants.index', compact('tournament', 'participants'));
    }

    public function store(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'player1_name' => 'required|string|max:255',
            'player2_name' => 'nullable|string|max:255',
            'contact'      => 'nullable|string|max:255',
            'seed'         => 'nullable|integer|min:1|max:100',
        ]);

        $validated['tournament_id'] = $tournament->id;
        $participant = Participant::create($validated);

        Standing::firstOrCreate([
            'tournament_id'  => $tournament->id,
            'participant_id' => $participant->id,
        ]);

        return redirect()->route('tournaments.participants.index', $tournament)
            ->with('success', 'Participant added successfully!');
    }

    public function update(Request $request, Tournament $tournament, Participant $participant)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'player1_name' => 'required|string|max:255',
            'player2_name' => 'nullable|string|max:255',
            'contact'      => 'nullable|string|max:255',
            'seed'         => 'nullable|integer|min:1|max:100',
        ]);

        $participant->update($validated);

        return redirect()->route('tournaments.participants.index', $tournament)
            ->with('success', 'Participant updated successfully!');
    }

    public function destroy(Tournament $tournament, Participant $participant)
    {
        $participant->delete();

        return redirect()->route('tournaments.participants.index', $tournament)
            ->with('success', 'Participant removed successfully!');
    }
}