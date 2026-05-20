<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TournamentMatch extends Model
{
    use HasFactory;

    protected $table = 'tournament_matches';

    protected $fillable = [
        'tournament_id', 'round_id', 'participant1_id', 'participant2_id',
        'winner_id', 'score1', 'score2', 'court_number', 'status',
        'is_bye', 'scheduled_at', 'completed_at',
    ];

    protected $casts = [
        'is_bye'       => 'boolean',
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function round(): BelongsTo
    {
        return $this->belongsTo(Round::class);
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

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function getScoreDisplayAttribute(): string
    {
        if ($this->is_bye) return 'BYE';
        if (!$this->isCompleted()) return 'vs';
        return "{$this->score1} – {$this->score2}";
    }
}