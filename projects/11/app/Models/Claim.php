<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Claim extends Model
{
    use SoftDeletes;

    protected $table = 'skin_claims';

    protected $fillable = [
        'league_id',
        'claim_text',
        'claimant_workos_id',
        'stake_points',
        'deadline',
        'verification_method',
        'evidence_note',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'stake_points' => 'integer',
        ];
    }

    public function league()
    {
        return $this->belongsTo(League::class, 'league_id');
    }

    public function resolutions()
    {
        return $this->hasMany(Resolution::class, 'claim_id')->orderBy('resolved_at', 'desc');
    }

    public function events()
    {
        return $this->hasMany(ClaimEvent::class, 'claim_id')->orderBy('created_at');
    }

    public function claimant()
    {
        return $this->belongsTo(User::class, 'claimant_workos_id', 'workos_id');
    }

    /**
     * The most recent resolution, if the claim has been resolved.
     */
    public function latestResolution(): ?Resolution
    {
        return $this->resolutions()->first();
    }

    /**
     * A pending claim whose deadline has passed is overdue: the leaderboard
     * rule "Unresolved after deadline" applies when someone resolves it as
     * unresolved.
     */
    public function isOverdue(): bool
    {
        return $this->status === 'pending'
            && $this->deadline !== null
            && $this->deadline->isPast();
    }

    /**
     * The landing-page preview: resolved claims from leagues the public may
     * read. A private league's claims stay private even after they are
     * resolved, so the league's status is part of the query.
     */
    public static function publicPreview(int $limit = 5)
    {
        return self::whereNull('deleted_at')
            ->where('status', '!=', 'pending')
            ->whereIn('league_id', League::where('status', 'public')->pluck('id'))
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
