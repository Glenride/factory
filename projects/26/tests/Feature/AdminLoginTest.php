<?php

namespace Tests\Feature;

use App\Models\BillingPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_magic_link_is_404_when_env_not_set(): void
    {
        $this->get('/admin/login/anything')->assertNotFound();
    }

    public function test_admin_magic_link_logs_owner_in_with_build_plan(): void
    {
        \Illuminate\Support\Facades\DB::table('am_billing_plans')->insert(['name' => 'Build', 'price_cents' => 29900, 'active' => 1]);
        config(['plainpage.admin_token_hash' => hash('sha256', 'test-token')]);
        config(['plainpage.admin_email' => 'owner@example.com']);

        $this->get('/admin/login/wrong')->assertNotFound();
        $this->get('/admin/login/test-token')->assertRedirect(route('dashboard'));

        $user = \App\Models\User::where('email', 'owner@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->is_admin);
        $this->assertTrue($user->isPaid());
        $this->assertTrue($user->canCreatePage());
        $this->assertAuthenticatedAs($user);
    }
}
