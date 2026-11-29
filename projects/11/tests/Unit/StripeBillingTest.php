<?php

namespace Tests\Unit;

use App\Services\StripeBilling;
use Tests\TestCase;

class StripeBillingTest extends TestCase
{
    public function test_placeholder_values_are_not_treated_as_configuration(): void
    {
        config([
            'services.stripe.key' => 'pk_test_your_stripe_publishable_key_here',
            'services.stripe.secret' => 'sk_test_your_stripe_secret_key_here',
        ]);

        $this->assertFalse((new StripeBilling)->isConfigured());
    }

    public function test_real_keys_enable_the_checkout(): void
    {
        config([
            'services.stripe.key' => 'pk_test_51abcdefghij',
            'services.stripe.secret' => 'sk_test_51abcdefghij',
        ]);

        $this->assertTrue((new StripeBilling)->isConfigured());
    }

    public function test_price_ids_come_from_the_per_app_env_config(): void
    {
        config([
            'services.stripe.price_community' => 'price_1SkinCommunity',
            'services.stripe.price_pilot' => 'price_1SkinPilot',
        ]);

        $billing = new StripeBilling();

        $this->assertSame('price_1SkinCommunity', $billing->priceId('community'));
        $this->assertSame('price_1SkinPilot', $billing->priceId('pilot'));
        $this->assertNull($billing->priceId('enterprise'));
    }

    public function test_an_unconfigured_price_id_keeps_checkout_off(): void
    {
        config(['services.stripe.price_pilot' => 'price_pilot_your_stripe_price_id_here']);

        $this->assertNull((new StripeBilling)->priceId('pilot'));
    }
}
