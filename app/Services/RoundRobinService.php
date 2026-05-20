<?php

namespace App\Services;

use App\Models\Match;
use App\Models\Round;
use App\Models\Tournament;
use App\Models\Participant;
use App\Models\Standing;
use Illuminate\Support\Facades\DB;

class RoundRobinService
{
    /**
     * Generate all round-robin rounds and matches for a tournament
     * using the Circle Method algorithm.
     */
    public function generateSchedule(Tournament $tournament): void
    {
        DB::transaction(function () use ($tournament) {
            // Clear existing schedule
            Round::where('tournament_id', $tournament->id)
                ->where('stage', 'round_robin')
                ->each(function (Round $round) {
                    TournamentMatch::where('round_id', $round->id)->delete();
                    $round->delete();
                });

            $participants = $tournament->participants()->orderBy('id')->get();
            $count = $participants->count();

            if ($count < 2) {
                throw new \RuntimeException('At least 2 participants are required to generate a schedule.');
            }

            // Add BYE if odd number of participants
            $hasBye = false;
            if ($count % 2 !== 0) {
                $hasBye = true;
                $bye = $participants->first()->replicate();
                $bye->name         = 'BYE';
                $bye->player1_name = 'BYE';
                $bye->is_bye       = true;
                $bye->tournament_id = $tournament->id;
                $bye->save();
                $participants->push($bye);
                $count++;
            }

            $ids = $participants->pluck('id')->toArray();
            $totalRounds = $count - 1;

            for ($round = 0; $round < $totalRounds; $round++) {
                $roundModel = Round::create([
                    'tournament_id' => $tournament->id,
                    'round_number'  => $round + 1,
                    'stage'         => 'round_robin',
                    'status'        => 'pending',
                ]);

                $pairs   = $this->circleMethodPairs($ids, $round);
                $court   = 1;
                $courts  = $tournament->number_of_courts;

                foreach ($pairs as $pair) {
                    [$id1, $id2] = $pair;
                    $p1 = $participants->firstWhere('id', $id1);
                    $p2 = $participants->firstWhere('id', $id2);
                    $isBye = ($p1?->is_bye ?? false) || ($p2?->is_bye ?? false);

                    TournamentMatch::create([
                        'tournament_id'   => $tournament->id,
                        'round_id'        => $roundModel->id,
                        'participant1_id' => $isBye ? ($p1->is_bye ? null : $id1) : $id1,
                        'participant2_id' => $isBye ? ($p2->is_bye ? null : $id2) : $id2,
                        'court_number'    => $isBye ? null : (($court - 1) % $courts + 1),
                        'status'          => $isBye ? 'bye' : 'scheduled',
                        'is_bye'          => $isBye,
                    ]);

                    if (!$isBye) {
                        $court++;
                    }
                }
            }

            // Create initial standings for all non-bye participants
            $this->initializeStandings($tournament);

            $tournament->update(['status' => 'active']);
        });
    }

    /**
     * Circle Method: rotate all positions except position 0 (fixed).
     * Returns pairs for a given round.
     */
    private function circleMethodPairs(array $ids, int $round): array
    {
        $n     = count($ids);
        $fixed = $ids[0];
        $rest  = array_slice($ids, 1);

        // Rotate 'rest' by $round positions
        $rotated = array_merge(
            array_slice($rest, $round % ($n - 1)),
            array_slice($rest, 0, $round % ($n - 1))
        );

        $pairs = [];
        // First pair: fixed vs last of rotated
        $pairs[] = [$fixed, end($rotated)];

        // Remaining pairs: mirror from each end
        $half = ($n / 2) - 1;
        for ($i = 0; $i < $half; $i++) {
            $pairs[] = [$rotated[$i], $rotated[$n - 2 - $i - 1]];
        }

        return $pairs;
    }

    /**
     * Initialize or reset standings rows for all real participants.
     */
    private function initializeStandings(Tournament $tournament): void
    {
        $tournament->participants()
            ->where('is_bye', false)
            ->each(function (Participant $p) use ($tournament) {
                Standing::updateOrCreate(
                    ['tournament_id' => $tournament->id, 'participant_id' => $p->id],
                    [
                        'games_played'       => 0,
                        'wins'               => 0,
                        'losses'             => 0,
                        'points_for'         => 0,
                        'points_against'     => 0,
                        'point_differential' => 0,
                        'total_score'        => 0,
                        'rank'               => null,
                        'advances_to_finals' => false,
                    ]
                );
            });
    }
}