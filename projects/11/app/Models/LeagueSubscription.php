<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * The league-side billing record (PRD table `skin_subscriptions`). Stripe's
 * own subscription rows stay in Cashier's `subscriptions` table; this table is
 * what the app reads to decide whether a league is paid, failed, or cancelled.
 */
class LeagueSubscription extends Model
{
    protected $table = 'skin_subscriptions';

    protected $fillable = [
        'league_id',
        'stripe_subscription_id',
        'stripe_customer_id',
        'plan',
        'status',
    ];

    public function league()
    {
        return $this->belongsTo(League::class, 'league_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
