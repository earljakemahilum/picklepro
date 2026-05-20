<?php

namespace App\Services;

use App\Models\Match;
use App\Models\Round;
use App\Models\Standing;
use App\Models\Tournament;
use App\Models\FinalsBracket;
use Illuminate\Support\Facades\DB;

class FinalsService
{
    /**
     * Generate the finals bracket from current standings.
     * Supports 4-team bracket (semi + final + 3rd place).
     */
    public function generateBracket(Tournament $tournament): void
    {
        DB::transaction(function () use ($tournament) {
            // Clean up any existing finals brackets and matches
            FinalsBracket::where('tournament_id', $tournament->id)->delete();
            TournamentMatch::whereHas('round', fn ($q) => $q->where('stage', '!=', 'round_robin'))
                ->where('tournament_id', $tournament->id)
                ->delete();
            Round::where('tournament_id', $tournament->id)
                ->where('stage', '!=', 'round_robin')
                ->delete();

            $advancing = $tournament->advancing_teams_count;

            $topStandings = Standing::with('participant')
                ->where('tournament_id', $tournament->id)
                ->orderBy('rank')
                ->limit($advancing)
                ->get();

            if ($topStandings->count() < 2) {
                throw new \RuntimeException('Not enough participants to generate finals bracket.');
            }

            if ($advancing === 4) {
                $this->generateFourTeamBracket($tournament, $topStandings);
            } else {
                $this->generateTwoTeamFinal($tournament, $topStandings);
            }

            $tournament->update(['status' => 'finals']);
        });
    }

    /**
     * Standard 4-team bracket: #1 vs #4, #2 vs #3 → Finals + 3rd Place
     */
    private function generateFourTeamBracket(Tournament $tournament, $standings): void
    {
        $p = $standings->keyBy('rank');

        // Semifinals round
        $semiRound = Round::create([
            'tournament_id' => $tournament->id,
            'round_number'  => 1,
            'stage'         => 'semifinals',
            'status'        => 'pending',
        ]);

        // Semi 1: #1 vs #4
        $semi1Match = TournamentMatch::create([
            'tournament_id'   => $tournament->id,
            'round_id'        => $semiRound->id,
            'participant1_id' => $p[1]?->participant_id,
            'participant2_id' => $p[4]?->participant_id,
            'court_number'    => 1,
            'status'          => 'scheduled',
        ]);

        FinalsBracket::create([
            'tournament_id'   => $tournament->id,
            'match_id'        => $semi1Match->id,
            'stage'           => 'semifinals',
            'seed1'           => 1,
            'seed2'           => 4,
            'participant1_id' => $p[1]?->participant_id,
            'participant2_id' => $p[4]?->participant_id,
            'bracket_position'=> 1,
            'status'          => 'ready',
        ]);

        // Semi 2: #2 vs #3
        $semi2Match = TournamentMatch::create([
            'tournament_id'   => $tournament->id,
            'round_id'        => $semiRound->id,
            'participant1_id' => $p[2]?->participant_id,
            'participant2_id' => $p[3]?->participant_id,
            'court_number'    => 2,
            'status'          => 'scheduled',
        ]);

        FinalsBracket::create([
            'tournament_id'   => $tournament->id,
            'match_id'        => $semi2Match->id,
            'stage'           => 'semifinals',
            'seed1'           => 2,
            'seed2'           => 3,
            'participant1_id' => $p[2]?->participant_id,
            'participant2_id' => $p[3]?->participant_id,
            'bracket_position'=> 2,
            'status'          => 'ready',
        ]);

        // Finals round (pending — will be populated after semis)
        $finalsRound = Round::create([
            'tournament_id' => $tournament->id,
            'round_number'  => 2,
            'stage'         => 'finals',
            'status'        => 'pending',
        ]);

        // Gold medal match placeholder
        $finalsMatch = TournamentMatch::create([
            'tournament_id' => $tournament->id,
            'round_id'      => $finalsRound->id,
            'court_number'  => 1,
            'status'        => 'scheduled',
        ]);

        FinalsBracket::create([
            'tournament_id'    => $tournament->id,
            'match_id'         => $finalsMatch->id,
            'stage'            => 'finals',
            'bracket_position' => 1,
            'status'           => 'pending',
        ]);

        // 3rd place match placeholder
        $thirdMatch = TournamentMatch::create([
            'tournament_id' => $tournament->id,
            'round_id'      => $finalsRound->id,
            'court_number'  => 2,
            'status'        => 'scheduled',
        ]);

        FinalsBracket::create([
            'tournament_id'    => $tournament->id,
            'match_id'         => $thirdMatch->id,
            'stage'            => 'third_place',
            'bracket_position' => 2,
            'status'           => 'pending',
        ]);
    }

    /**
     * Simple 2-team final
     */
    private function generateTwoTeamFinal(Tournament $tournament, $standings): void
    {
        $finalsRound = Round::create([
            'tournament_id' => $tournament->id,
            'round_number'  => 1,
            'stage'         => 'finals',
            'status'        => 'pending',
        ]);

        $p1 = $standings->firstWhere('rank', 1);
        $p2 = $standings->firstWhere('rank', 2);

        $match = TournamentMatch::create([
            'tournament_id'   => $tournament->id,
            'round_id'        => $finalsRound->id,
            'participant1_id' => $p1?->participant_id,
            'participant2_id' => $p2?->participant_id,
            'court_number'    => 1,
            'status'          => 'scheduled',
        ]);

        FinalsBracket::create([
            'tournament_id'   => $tournament->id,
            'match_id'        => $match->id,
            'stage'           => 'finals',
            'seed1'           => 1,
            'seed2'           => 2,
            'participant1_id' => $p1?->participant_id,
            'participant2_id' => $p2?->participant_id,
            'bracket_position'=> 1,
            'status'          => 'ready',
        ]);
    }

    /**
     * After a semifinals match completes, populate the finals/3rd place brackets.
     */
    public function advanceFromSemifinals(Tournament $tournament): void
    {
        DB::transaction(function () use ($tournament) {
            $semiBrackets = FinalsBracket::with(['match', 'participant1', 'participant2'])
                ->where('tournament_id', $tournament->id)
                ->where('stage', 'semifinals')
                ->get();

            $allComplete = $semiBrackets->every(fn ($b) => $b->status === 'completed');
            if (!$allComplete) return;

            $semi1 = $semiBrackets->firstWhere('bracket_position', 1);
            $semi2 = $semiBrackets->firstWhere('bracket_position', 2);

            $goldFinal    = FinalsBracket::where('tournament_id', $tournament->id)->where('stage', 'finals')->first();
            $thirdPlace   = FinalsBracket::where('tournament_id', $tournament->id)->where('stage', 'third_place')->first();

            if ($goldFinal) {
                $goldFinal->update([
                    'participant1_id' => $semi1->winner_id,
                    'participant2_id' => $semi2->winner_id,
                    'status'          => 'ready',
                ]);
                TournamentMatch::where('id', $goldFinal->match_id)->update([
                    'participant1_id' => $semi1->winner_id,
                    'participant2_id' => $semi2->winner_id,
                ]);
            }

            if ($thirdPlace) {
                $semi1Loser = ($semi1->winner_id === $semi1->participant1_id)
                    ? $semi1->participant2_id
                    : $semi1->participant1_id;
                $semi2Loser = ($semi2->winner_id === $semi2->participant1_id)
                    ? $semi2->participant2_id
                    : $semi2->participant1_id;

                $thirdPlace->update([
                    'participant1_id' => $semi1Loser,
                    'participant2_id' => $semi2Loser,
                    'status'          => 'ready',
                ]);
                TournamentMatch::where('id', $thirdPlace->match_id)->update([
                    'participant1_id' => $semi1Loser,
                    'participant2_id' => $semi2Loser,
                ]);
            }
        });
    }
}