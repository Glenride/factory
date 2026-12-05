<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingPlan extends Model
{
    protected $table = 'am_billing_plans';

    protected $fillable = ['name', 'price_cents', 'stripe_product_id', 'stripe_price_id', 'active'];

    public function price(): string
    {
        return '$'.number_format($this->price_cents / 100, 0);
    }

    /**
     * The Stripe Price ID used at checkout. The Build price is read from
     * .env at checkout time, so pasting a real price ID is the only step;
     * historical rows keep whatever they were sold with.
     */
    public function stripePriceId(): ?string
    {
        if ($this->name === 'Build') {
            return config('services.stripe.price_build') ?: $this->stripe_price_id;
        }

        return $this->stripe_price_id;
    }
}
