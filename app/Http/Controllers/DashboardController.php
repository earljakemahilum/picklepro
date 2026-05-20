<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Participant;
use App\Models\TournamentMatch;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'     => Tournament::count(),
            'active'    => Tournament::where('status', 'ongoing')->count(),
            'finals'    => Tournament::where('status', 'finals')->count(),
            'completed' => Tournament::where('status', 'completed')->count(),
        ];

        $recentTournaments = Tournament::withCount('participants')
            ->latest()
            ->take(5)
            ->get();

        $upcomingMatches = TournamentMatch::with(['participant1', 'participant2', 'round', 'tournament'])
            ->where('status', 'scheduled')
            ->whereNotNull('court_number')
            ->latest()
            ->take(5)
            ->get();

        $recentResults = TournamentMatch::with(['participant1', 'participant2', 'winner', 'round', 'tournament'])
            ->where('status', 'completed')
            ->orderByDesc('completed_at')
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'recentTournaments',
            'upcomingMatches',
            'recentResults'
        ));
    }
}