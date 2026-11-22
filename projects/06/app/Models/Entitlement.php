<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entitlement extends Model
{
    protected $table = 'day2_entitlements';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'plan',
        'status',
        'purchased_at',
        'refunded_at',
        'stripe_session_id',
        'stripe_payment_intent_id',
    ];

    protected $casts = [
        'purchased_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Grant a plan once Stripe confirms the payment. Idempotent per checkout
     * session so the webhook and the success page cannot double-record.
     */
    public static function recordPayment(User $user, string $plan, ?string $sessionId, ?string $paymentIntentId): void
    {
        if ($sessionId && self::where('stripe_session_id', $sessionId)->exists()) {
            return;
        }

        self::create([
            'user_id' => $user->id,
            'plan' => $plan,
            'status' => 'active',
            'purchased_at' => now(),
            'stripe_session_id' => $sessionId,
            'stripe_payment_intent_id' => $paymentIntentId,
        ]);
    }

    /**
     * A Stripe refund takes the plan away: the entitlement stops counting
     * immediately (projects/06/PRD.md).
     */
    public static function markRefunded(string $paymentIntentId): int
    {
        return self::where('stripe_payment_intent_id', $paymentIntentId)
            ->where('status', 'active')
            ->update(['status' => 'refunded', 'refunded_at' => now()]);
    }

    /**
     * Active entitlements, highest plan first. "ops_review" outranks "starter".
     */
    public static function activePlansFor(User $user): array
    {
        $plans = self::where('user_id', $user->id)
            ->where('status', 'active')
            ->pluck('plan')
            ->unique()
            ->all();

        usort($plans, function (string $a, string $b): int {
            return self::rank($a) <=> self::rank($b);
        });

        return $plans;
    }

    /**
     * The plan the user is on: the highest active paid plan, otherwise free.
     */
    public static function planFor(User $user): string
    {
        return activePlansFor($user)[0] ?? 'free';
    }

    /**
     * Lower rank = better plan. Unknown plans rank last.
     */
    private static function rank(string $plan): int
    {
        $position = array_search($plan, ['ops_review', 'starter'], true);

        return $position === false ? PHP_INT_MAX : $position;
    }
}
