<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinalsBracket extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id', 'match_id', 'stage', 'seed1', 'seed2',
        'participant1_id', 'participant2_id', 'winner_id', 'status',
        'bracket_position',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(TournamentMatch::class);
    }

    public function participant1(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'participant1_id');
    }

    public function participant2(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'participant2_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'winner_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function getStageLabelAttribute(): string
    {
        return match ($this->stage) {
            'quarterfinals' => 'Quarterfinals',
            'semifinals'    => 'Semifinals',
            'third_place'   => '3rd Place',
            'finals'        => 'Finals',
            default         => ucfirst($this->stage),
        };
    }
}