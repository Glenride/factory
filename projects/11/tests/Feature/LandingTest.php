<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\League;
use App\Models\Resolution;
use App\Models\Rule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_landing_page_shows_the_ledger_rules_plans_and_seed_claims(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Stake Ledger');
        $response->assertSee('How it works');
        $response->assertSee('Public leaderboard preview');
        $response->assertSee('This product will hit 10k users by June.');
        $response->assertSee('Community League');
        $response->assertSee('$49/mo');
        // Rules come from skin_rules, not a hard-coded list.
        $response->assertSee('+100');
        $response->assertSee('-100');
        $response->assertSee('-50');
    }

    public function test_seed_data_ships_five_claims_two_resolutions_and_the_prd_rules(): void
    {
        $this->assertSame(5, Claim::count());
        $this->assertSame(2, Resolution::count());

        $this->assertSame(100, Rule::forOutcome('correct')->points);
        $this->assertSame(-100, Rule::forOutcome('false')->points);
        $this->assertSame(0, Rule::forOutcome('pending')->points);
        $this->assertSame(-50, Rule::forOutcome('unresolved')->points);
    }

    public function test_the_landing_preview_never_shows_a_private_league_claim(): void
    {
        $league = League::create([
            'name' => 'Private Pilot League',
            'slug' => 'private-pilot',
            'owner_workos_id' => 'private_owner',
            'status' => 'active',
        ]);

        Claim::create([
            'league_id' => $league->id,
            'claim_text' => 'A resolved claim inside a private league.',
            'claimant_workos_id' => 'private_owner',
            'stake_points' => 90,
            'deadline' => '2026-12-01',
            'verification_method' => 'Public artifact',
            'status' => 'correct',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('A resolved claim inside a private league.');
        // The public sample league's seeded claims still show.
        $response->assertSee('This product will hit 10k users by June.');
    }

    public function test_visitors_can_read_the_public_leaderboard_without_signing_in(): void
    {
        $response = $this->get('/leaderboard');

        $response->assertOk();
        $response->assertSee('Prism / the Den Public League');
        $response->assertSee('Points table');
    }

    public function test_guests_are_sent_to_sign_in_for_dashboard_billing_and_the_composer(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/billing')->assertRedirect('/login');
        $this->get('/claims/create')->assertRedirect('/login');
        $this->get('/settings')->assertRedirect('/login');
    }
}
