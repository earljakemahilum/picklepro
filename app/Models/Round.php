<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Round extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id', 'round_number', 'stage', 'status',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class)->orderBy('court_number');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function isComplete(): bool
    {
        return $this->matches()
            ->where('is_bye', false)
            ->where('status', '!=', 'completed')
            ->doesntExist();
    }

    public function getLabelAttribute(): string
    {
        if ($this->stage === 'round_robin') {
            return "Round {$this->round_number}";
        }
        return ucfirst(str_replace('_', ' ', $this->stage));
    }
}