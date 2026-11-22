<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'app_08_plans';

    protected $fillable = [
        'name',
        'price_cents',
        'type',
        'stripe_product_id',
        'stripe_price_id',
    ];

    public function price(): string
    {
        return '$'.number_format($this->price_cents / 100, 0);
    }

    /*
     * Stripe price ids come from this app's own Stripe products. A plan can
     * also carry an env-configured price id, which keeps the checkout working
     * before the product rows are filled in.
     */
    public function stripePriceId(): ?string
    {
        $fromEnv = match (strtolower($this->name)) {
            'sprint' => config('services.stripe.price_sprint'),
            'review' => config('services.stripe.price_review'),
            default => null,
        };

        return $fromEnv ?: $this->stripe_price_id;
    }
}
