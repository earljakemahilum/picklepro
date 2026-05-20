<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Standing;

class StandingController extends Controller
{
public function index(Tournament $tournament)
{
    $standings = $tournament->standings()
        ->with('participant')
        ->orderBy('points_for', 'desc')
        ->orderBy('wins', 'desc')
        ->orderBy('point_differential', 'desc')
        ->get();

    // Reassign ranks based on correct order
    $standings->each(function ($standing, $index) {
        $standing->rank = $index + 1;
        $standing->saveQuietly();
    });

    return view('standings.index', compact('tournament', 'standings'));
}
}
