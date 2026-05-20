<?php

namespace App\Services;

use App\Models\Match;
use App\Models\Standing;
use App\Models\Tournament;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StandingsService
{
    /**
     * Recalculate all standings for the tournament from scratch.
     * Ranking order: 1. Total Score (points_for) → 2. Point Differential → 3. Wins → 4. Head-to-head
     */
    public function recalculate(Tournament $tournament): void
    {
        DB::transaction(function () use ($tournament) {
            // Reset all standings
            Standing::where('tournament_id', $tournament->id)->update([
                'games_played'       => 0,
                'wins'               => 0,
                'losses'             => 0,
                'points_for'         => 0,
                'points_against'     => 0,
                'point_differential' => 0,
                'total_score'        => 0,
                'rank'               => null,
            ]);

            // Aggregate from all completed round-robin matches
            $completedMatches = TournamentMatch::with(['participant1', 'participant2', 'winner', 'round'])
                ->where('tournament_id', $tournament->id)
                ->where('status', 'completed')
                ->where('is_bye', false)
                ->whereHas('round', fn ($q) => $q->where('stage', 'round_robin'))
                ->get();

            $stats = []; // [participant_id => [...stats]]

            foreach ($completedMatches as $match) {
                $p1Id = $match->participant1_id;
                $p2Id = $match->participant2_id;

                $this->ensureEntry($stats, $p1Id);
                $this->ensureEntry($stats, $p2Id);

                $stats[$p1Id]['games_played']++;
                $stats[$p2Id]['games_played']++;
                $stats[$p1Id]['points_for']     += $match->score1;
                $stats[$p1Id]['points_against'] += $match->score2;
                $stats[$p2Id]['points_for']     += $match->score2;
                $stats[$p2Id]['points_against'] += $match->score1;

                if ($match->winner_id === $p1Id) {
                    $stats[$p1Id]['wins']++;
                    $stats[$p2Id]['losses']++;
                } else {
                    $stats[$p2Id]['wins']++;
                    $stats[$p1Id]['losses']++;
                }
            }

            // Persist raw stats
            foreach ($stats as $participantId => $s) {
                $diff = $s['points_for'] - $s['points_against'];
                Standing::where('tournament_id', $tournament->id)
                    ->where('participant_id', $participantId)
                    ->update([
                        'games_played'       => $s['games_played'],
                        'wins'               => $s['wins'],
                        'losses'             => $s['losses'],
                        'points_for'         => $s['points_for'],
                        'points_against'     => $s['points_against'],
                        'point_differential' => $diff,
                        'total_score'        => $s['points_for'], // primary ranking metric
                    ]);
            }

            // Now rank them with tiebreakers
            $standings = Standing::with('participant')
                ->where('tournament_id', $tournament->id)
                ->get();

            $sorted = $this->sortWithTiebreakers($standings, $completedMatches);

            foreach ($sorted as $rank => $standing) {
                $standing->rank = $rank + 1;
                $standing->advances_to_finals = ($rank + 1) <= $tournament->advancing_teams_count
                    && $tournament->finals_enabled;
                $standing->save();
            }
        });
    }

    /**
     * Sort standings using the full tiebreaker chain.
     */
    private function sortWithTiebreakers(Collection $standings, Collection $matches): Collection
    {
        return $standings->sort(function (Standing $a, Standing $b) use ($matches) {
            // 1. Total score (points_for) descending
            if ($a->total_score !== $b->total_score) {
                return $b->total_score <=> $a->total_score;
            }

            // 2. Point differential descending
            if ($a->point_differential !== $b->point_differential) {
                return $b->point_differential <=> $a->point_differential;
            }

            // 3. Wins descending
            if ($a->wins !== $b->wins) {
                return $b->wins <=> $a->wins;
            }

            // 4. Head-to-head
            $h2h = $this->headToHead($a->participant_id, $b->participant_id, $matches);
            return $h2h; // positive = b wins h2h (b ranks higher)
        })->values();
    }

    /**
     * Returns negative if $aId beat $bId, positive if $bId beat $aId, 0 for tie.
     */
    private function headToHead(int $aId, int $bId, Collection $matches): int
    {
        $h2hMatches = $matches->filter(function (TournamentMatch $m) use ($aId, $bId) {
            return ($m->participant1_id === $aId && $m->participant2_id === $bId)
                || ($m->participant1_id === $bId && $m->participant2_id === $aId);
        });

        $aWins = $h2hMatches->filter(fn ($m) => $m->winner_id === $aId)->count();
        $bWins = $h2hMatches->filter(fn ($m) => $m->winner_id === $bId)->count();

        if ($aWins > $bWins) return -1; // a is higher rank
        if ($bWins > $aWins) return 1;  // b is higher rank
        return 0;
    }

    private function ensureEntry(array &$stats, int $id): void
    {
        if (!isset($stats[$id])) {
            $stats[$id] = [
                'games_played'   => 0,
                'wins'           => 0,
                'losses'         => 0,
                'points_for'     => 0,
                'points_against' => 0,
            ];
        }
    }
}