<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Standing extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id', 'participant_id', 'games_played', 'wins', 'losses',
        'points_for', 'points_against', 'point_differential', 'total_score',
        'rank', 'advances_to_finals',
    ];

    protected $casts = [
        'advances_to_finals' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function getWinRateAttribute(): string
    {
        if ($this->games_played === 0) return '0%';
        return round(($this->wins / $this->games_played) * 100) . '%';
    }
}