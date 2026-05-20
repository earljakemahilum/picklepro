<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
    'name',
    'venue',
    'notes',
    'start_date',
    'status',
    'format',
    'number_of_courts',
    'score_limit',
    'advancing_teams_count',
    'finals_enabled',
];

protected $casts = [
    'finals_enabled' => 'boolean',
    'start_date'     => 'date',
];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function activeParticipants(): HasMany
    {
        return $this->hasMany(Participant::class)->where('is_bye', false);
    }

    public function rounds(): HasMany
    {
        return $this->hasMany(Round::class)->orderBy('round_number');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class);
    }

    public function standings(): HasMany
    {
        return $this->hasMany(Standing::class)->orderBy('rank');
    }

    public function finalsBrackets(): HasMany
    {
        return $this->hasMany(FinalsBracket::class);
    }

    // ─── Computed / Helper methods ────────────────────────────────────────────

    public function isScheduled(): bool
    {
        return $this->rounds()->exists();
    }

    public function getCompletedMatchesCountAttribute(): int
    {
        return $this->matches()->where('status', 'completed')->count();
    }

    public function getTotalMatchesCountAttribute(): int
    {
        return $this->matches()->where('is_bye', false)->count();
    }

    public function getProgressPercentageAttribute(): int
    {
        $total = $this->total_matches_count;
        if ($total === 0) return 0;
        return (int) round(($this->completed_matches_count / $total) * 100);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'                => 'Draft',
            'active'               => 'Active',
            'round_robin_complete' => 'Round Robin Complete',
            'finals'               => 'Finals Stage',
            'completed'            => 'Completed',
            default                => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft'                => 'gray',
            'active'               => 'emerald',
            'round_robin_complete' => 'amber',
            'finals'               => 'blue',
            'completed'            => 'violet',
            default                => 'gray',
        };
    }
}