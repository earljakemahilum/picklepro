<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id', 'name', 'player1_name', 'player2_name',
        'contact', 'seed', 'is_bye',
    ];

    protected $casts = [
        'is_bye' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function standing(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Standing::class);
    }

    public function matchesAsParticipant1(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TournamentMatch::class, 'participant1_id');
    }

    public function matchesAsParticipant2(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TournamentMatch::class, 'participant2_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function getDisplayNameAttribute(): string
    {
        return $this->name;
    }

    public function getPlayersAttribute(): string
    {
        if ($this->player2_name) {
            return "{$this->player1_name} / {$this->player2_name}";
        }
        return $this->player1_name;
    }
}