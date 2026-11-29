<?php

/*
|--------------------------------------------------------------------------
| Day-2 Ops plans
|--------------------------------------------------------------------------
|
| The three plans from projects/06/PRD.md. Prices are one-time Stripe
| purchases; the Stripe Price IDs come from .env (placeholders there, never
| real secrets). Limits are enforced server-side in the controllers against
| the entitlement rows in day2_entitlements.
|
*/

return [
    'plans' => [
        'free' => [
            'label' => 'Free',
            'price_display' => '$0',
            'stripe_price_key' => null,
            'limits' => [
                'issues' => 5,
                'metrics' => 10,
                'history' => 5,   // status events and patch entries shown
                'workspaces' => 1,
                'export' => false,
                'review' => false,
            ],
        ],
        'starter' => [
            'label' => 'Day-2 Starter',
            'price_display' => '$49.00',
            'stripe_price_key' => 'price_day2_starter',
            'limits' => [
                'issues' => PHP_INT_MAX,
                'metrics' => PHP_INT_MAX,
                'history' => PHP_INT_MAX,
                'workspaces' => PHP_INT_MAX,
                'export' => true,
                'review' => false,
            ],
        ],
        'ops_review' => [
            'label' => 'Ops Review',
            'price_display' => '$374.50',
            'stripe_price_key' => 'price_ops_review',
            'limits' => [
                'issues' => PHP_INT_MAX,
                'metrics' => PHP_INT_MAX,
                'history' => PHP_INT_MAX,
                'workspaces' => PHP_INT_MAX,
                'export' => true,
                'review' => true,
            ],
        ],
    ],
];
