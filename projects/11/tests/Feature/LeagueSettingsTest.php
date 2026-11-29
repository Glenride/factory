<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\League;
use App\Models\LeagueSubscription;
use App\Models\Member;
use App\Models\Point;
use App\Models\Report;
use App\Models\Resolution;
use App\Models\Rule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeagueSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function ownedLeague(string $ownerWorkosId): League
    {
        $league = League::create([
            'name' => 'Owner League',
            'slug' => 'owner-league',
            'owner_workos_id' => $ownerWorkosId,
            'status' => 'active',
        ]);

        Member::create([
            'league_id' => $league->id,
            'workos_id' => $ownerWorkosId,
            'role' => 'owner',
            'joined_at' => now(),
        ]);

        return $league;
    }

    public function test_a_non_member_cannot_open_league_settings(): void
    {
        $this->ownedLeague('owner_one');
        $stranger = User::factory()->create(['workos_id' => 'stranger', 'email' => 'stranger@example.com']);

        $this->actingAs($stranger)->get('/leagues/owner-league')->assertStatus(403);
    }

    public function test_the_public_league_is_read_only_for_non_members(): void
    {
        $stranger = User::factory()->create(['workos_id' => 'stranger', 'email' => 'stranger@example.com']);

        $this->actingAs($stranger)->get('/leagues/prism-the-den')->assertStatus(403);

        $response = $this->actingAs($stranger)->put('/leagues/prism-the-den/rules', [
            'points' => ['correct' => 500],
        ]);

        $response->assertStatus(403);
        $this->assertSame(100, Rule::forOutcome('correct')->points);
    }

    public function test_the_owner_can_rename_the_league_and_the_slug_follows(): void
    {
        $owner = User::factory()->create(['workos_id' => 'owner_one']);
        $league = $this->ownedLeague('owner_one');

        $response = $this->actingAs($owner)->put(route('leagues.update', $league), [
            'name' => 'Owner League Renamed',
        ]);

        $response->assertRedirect('/leagues/owner-league-renamed');
        $this->assertSame('Owner League Renamed', $league->fresh()->name);
        $this->assertSame('owner-league-renamed', $league->fresh()->slug);
    }

    public function test_the_owner_can_invite_a_known_user_and_remove_them(): void
    {
        $owner = User::factory()->create(['workos_id' => 'owner_one']);
        $league = $this->ownedLeague('owner_one');

        $invitee = User::factory()->create([
            'workos_id' => 'invited_one',
            'email' => 'invited@example.com',
            'display_name' => 'Invited Member',
        ]);

        $response = $this->actingAs($owner)->post(route('leagues.invite', $league), [
            'email' => 'invited@example.com',
            'role' => 'member',
        ]);

        $response->assertRedirect(route('leagues.show', $league));
        $response->assertSessionHas('status');
        $this->assertSame(1, Member::where('league_id', $league->id)->where('workos_id', 'invited_one')->count());

        $this->actingAs($owner)->post(route('leagues.remove', $league), ['workos_id' => 'invited_one'])
            ->assertRedirect(route('leagues.show', $league));

        $this->assertSame(0, Member::where('league_id', $league->id)->where('workos_id', 'invited_one')->count());
    }

    public function test_inviting_an_unknown_email_reports_the_failure(): void
    {
        $owner = User::factory()->create(['workos_id' => 'owner_one']);
        $league = $this->ownedLeague('owner_one');

        $response = $this->actingAs($owner)->post(route('leagues.invite', $league), [
            'email' => 'nobody@example.com',
            'role' => 'member',
        ]);

        $response->assertRedirect(route('leagues.show', $league));
        $response->assertSessionHas('error');
        $this->assertSame(1, Member::where('league_id', $league->id)->count());
    }

    public function test_the_owner_can_change_the_scoring_rules_and_resolutions_use_them(): void
    {
        $owner = User::factory()->create(['workos_id' => 'owner_one']);
        $league = $this->ownedLeague('owner_one');

        $response = $this->actingAs($owner)->put(route('leagues.rules', $league), [
            'points' => [
                'correct' => 250,
                'false' => -75,
                'pending' => 0,
                'unresolved' => -25,
            ],
        ]);

        $response->assertRedirect(route('leagues.show', $league));
        $this->assertSame(250, Rule::forOutcome('correct')->points);

        $claim = Claim::create([
            'league_id' => $league->id,
            'claim_text' => 'Custom rule claim.',
            'claimant_workos_id' => 'owner_one',
            'stake_points' => 10,
            'deadline' => '2026-12-01',
            'verification_method' => 'Public artifact',
            'status' => 'pending',
        ]);

        Resolution::create([
            'claim_id' => $claim->id,
            'outcome' => 'correct',
            'resolved_at' => now(),
        ]);

        Point::addPoints('owner_one', $league->id, Rule::forOutcome('correct')->points);

        $this->assertSame(250, Point::where('workos_id', 'owner_one')->where('league_id', $league->id)->value('points'));
    }

    public function test_a_cancelled_league_cannot_be_edited(): void
    {
        $owner = User::factory()->create(['workos_id' => 'owner_one']);
        $league = $this->ownedLeague('owner_one');
        $league->update(['status' => 'cancelled']);

        $this->actingAs($owner)->put(route('leagues.update', $league), ['name' => 'Renamed anyway'])->assertStatus(403);
        $this->assertSame('Owner League', $league->fresh()->name);
    }

    public function test_the_monthly_report_is_generated_and_stored(): void
    {
        $owner = User::factory()->create(['workos_id' => 'owner_one']);
        $league = $this->ownedLeague('owner_one');

        $claim = Claim::create([
            'league_id' => $league->id,
            'claim_text' => 'Reported claim.',
            'claimant_workos_id' => 'owner_one',
            'stake_points' => 10,
            'deadline' => '2026-11-30',
            'verification_method' => 'Public artifact',
            'status' => 'pending',
        ]);

        Resolution::create([
            'claim_id' => $claim->id,
            'outcome' => 'correct',
            'evidence_url' => 'https://example.com/proof',
            'resolved_at' => now(),
        ]);

        $response = $this->actingAs($owner)->get(route('leagues.report', $league));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=utf-8');
        $this->assertStringContainsString('Reported claim.', $response->getContent());

        $report = Report::where('league_id', $league->id)->first();
        $this->assertNotNull($report);
        $this->assertSame(route('leagues.report.csv', [$league->slug, $report->id]), $report->csv_url);
    }
}
