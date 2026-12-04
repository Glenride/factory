<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * PRD addendum v2 (2026-12-03): the $49 Template plan is dropped as a
     * price. The plain template is folded into the $299 Build. The row
     * stays so historical subscriptions keep their plan reference; it is
     * deactivated and zeroed so it can never be sold or shown again.
     */
    public function up(): void
    {
        DB::table('am_billing_plans')
            ->where('name', 'Template')
            ->update(['active' => false, 'price_cents' => 0]);
    }

    public function down(): void
    {
        DB::table('am_billing_plans')
            ->where('name', 'Template')
            ->update(['active' => true, 'price_cents' => 4900]);
    }
};
