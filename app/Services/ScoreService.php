<?php

namespace App\Services;

use App\Models\Match;
use App\Models\Round;
use App\Models\FinalsBracket;
use App\Models\Tournament;
use Illuminate\Support\Facades\DB;

class ScoreService
{
    public function __construct(
        private readonly StandingsService $standingsService,
        private readonly FinalsService    $finalsService,
    ) {}

    /**
     * Record scores for a match, determine winner, and cascade updates.
     */
    public function recordScore(TournamentMatch $match, int $score1, int $score2): void
    {
        DB::transaction(function () use ($match, $score1, $score2) {
            $winnerId = $score1 > $score2
                ? $match->participant1_id
                : $match->participant2_id;

            $match->update([
                'score1'       => $score1,
                'score2'       => $score2,
                'winner_id'    => $winnerId,
                'status'       => 'completed',
                'completed_at' => now(),
            ]);

            $round = $match->round;

            if ($round->stage === 'round_robin') {
                // Recalculate standings after every RR match
                $this->standingsService->recalculate($match->tournament);
                $this->updateRoundStatus($round);
                $this->updateTournamentRRStatus($match->tournament);
            } else {
                // Finals stage: update bracket
                $this->updateFinalsBracket($match, $winnerId);
                $this->checkTournamentCompletion($match->tournament);
            }
        });
    }

    /**
     * Update round status to completed when all matches done.
     */
    private function updateRoundStatus(Round $round): void
    {
        if ($round->isComplete()) {
            $round->update(['status' => 'completed']);
        } else {
            $round->update(['status' => 'in_progress']);
        }
    }

    /**
     * Transition tournament to round_robin_complete when all RR rounds done.
     */
    private function updateTournamentRRStatus(Tournament $tournament): void
    {
        $allComplete = Round::where('tournament_id', $tournament->id)
            ->where('stage', 'round_robin')
            ->where('status', '!=', 'completed')
            ->doesntExist();

        if ($allComplete && $tournament->status === 'active') {
            $tournament->update(['status' => 'round_robin_complete']);
        }
    }

    /**
     * Update finals bracket on match completion and advance if needed.
     */
    private function updateFinalsBracket(TournamentMatch $match, int $winnerId): void
    {
        $bracket = FinalsBracket::where('match_id', $match->id)->first();
        if (!$bracket) return;

        $bracket->update([
            'winner_id' => $winnerId,
            'status'    => 'completed',
        ]);

        // If semifinals just completed, advance to finals
        if ($bracket->stage === 'semifinals') {
            $this->finalsService->advanceFromSemifinals($match->tournament);
        }
    }

    /**
     * Mark tournament as completed when all finals matches are done.
     */
    private function checkTournamentCompletion(Tournament $tournament): void
    {
        $allFinalsDone = FinalsBracket::where('tournament_id', $tournament->id)
            ->where('status', '!=', 'completed')
            ->doesntExist();

        if ($allFinalsDone) {
            $tournament->update(['status' => 'completed']);
        }
    }
}