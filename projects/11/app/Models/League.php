<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class League extends Model
{
    protected $table = 'skin_leagues';

    protected $fillable = [
        'name',
        'slug',
        'owner_workos_id',
        'stripe_customer_id',
        'status',
    ];

    public function getRouteKey()
    {
        return $this->slug;
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'league_id');
    }

    public function claims()
    {
        return $this->hasMany(Claim::class, 'league_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(LeagueSubscription::class, 'league_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'league_id');
    }

    public function points()
    {
        return $this->hasMany(Point::class, 'league_id');
    }

    public function isPublic(): bool
    {
        return $this->status === 'public';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isMember(?string $workosId): bool
    {
        return $workosId !== null && $this->members()->where('workos_id', $workosId)->exists();
    }

    public function isOwner(?string $workosId): bool
    {
        return $workosId !== null && $this->owner_workos_id === $workosId;
    }

    /**
     * PRD access rules:
     *  - the public sample league and its leaderboard are readable by anyone;
     *  - a private league is readable only by its owner and members;
     *  - posting a claim needs a signed-in user and a league that is not
     *    cancelled: the public league is open, a private league needs membership;
     *  - resolving, inviting, removing, and editing rules need membership.
     */
    public function canRead(?string $workosId): bool
    {
        return $this->isPublic() || $this->isMember($workosId) || $this->isOwner($workosId);
    }

    public function canPost(?string $workosId): bool
    {
        if ($this->isCancelled()) {
            return false;
        }

        return $this->isPublic() || $this->isMember($workosId) || $this->isOwner($workosId);
    }

    public function canManage(?string $workosId): bool
    {
        if ($this->isCancelled()) {
            return false;
        }

        return $this->isMember($workosId) || $this->isOwner($workosId);
    }

    /**
     * The next deadline in the league, used on the dashboard league overview.
     */
    public function nextDeadline()
    {
        return $this->claims()
            ->whereNull('deleted_at')
            ->whereNotNull('deadline')
            ->orderBy('deadline')
            ->first()?->deadline;
    }

    /**
     * Leagues a visitor may see on the leaderboard: the public sample league,
     * plus any league the signed-in user owns or belongs to.
     */
    public static function visibleTo(?User $user)
    {
        $query = self::where('status', 'public');

        if ($user) {
            $query = self::where('status', 'public')
                ->orWhere('owner_workos_id', $user->workos_id)
                ->orWhereIn('id', Member::where('workos_id', $user->workos_id)->pluck('league_id'))
                ->orderBy('name');
        }

        return $query->orderBy('name')->get();
    }

    public static function makeSlug(string $name): string
    {
        return Str::slug($name) ?: 'league';
    }
}
