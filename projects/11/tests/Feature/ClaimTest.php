<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\League;
use App\Models\Member;
use App\Models\Point;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClaimTest extends TestCase
{
    use RefreshDatabase;

    protected function user(string $workosId): User
    {
        return User::factory()->create([
            'workos_id' => $workosId,
            'display_name' => $workosId,
            'email' => $workosId.'@example.com',
        ]);
    }

    public function test_a_signed_in_user_posts_a_claim_with_stake_deadline_and_verification(): void
    {
        $user = $this->user('user_ada');

        $response = $this->actingAs($user)->post('/claims', [
            'league' => 'prism-the-den',
            'claim_text' => 'This app will ship a working leaderboard by Dec 1.',
            'stake_points' => 40,
            'deadline' => '2026-12-01',
            'verification_method' => 'GitHub commit log',
            'evidence_note' => 'The commit will be tagged shipped.',
        ]);

        $claim = Claim::where('claimant_workos_id', 'user_ada')->first();

        $this->assertNotNull($claim);
        $response->assertRedirect(route('claims.show', $claim));

        $this->assertSame('pending', $claim->status);
        $this->assertSame(40, $claim->stake_points);
        $this->assertSame('2026-12-01', $claim->deadline->toDateString());
        $this->assertSame('GitHub commit log', $claim->verification_method);
        $this->assertSame('The commit will be tagged shipped.', $claim->evidence_note);
        $this->assertSame('created', $claim->events()->first()->event_type);
    }

    public function test_a_claim_without_the_prd_fields_is_rejected(): void
    {
        $user = $this->user('user_incomplete');

        $response = $this->actingAs($user)->post('/claims', [
            'claim_text' => 'A claim with no stake and no deadline.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('errors');
        $this->assertSame(5, Claim::count()); // only the seeded claims exist
    }

    public function test_a_free_signed_in_user_cannot_resolve_a_claim(): void
    {
        $claim = Claim::where('claim_text', 'This community will sign 3 pilot members.')->first();
        $outsider = $this->user('user_outsider');

        $response = $this->actingAs($outsider)->post(route('claims.resolve', $claim), [
            'outcome' => 'correct',
            'evidence_url' => 'https://example.com/proof',
        ]);

        $response->assertStatus(403);
        $this->assertSame('pending', $claim->fresh()->status);
    }

    public function test_a_league_member_resolves_a_claim_and_the_rule_moves_the_points(): void
    {
        $claim = Claim::where('claim_text', 'This community will sign 3 pilot members.')->first();
        $resolver = User::where('workos_id', 'workos_seed_den')->first();

        $before = Point::where('workos_id', $claim->claimant_workos_id)->where('league_id', $claim->league_id)->value('points');

        $response = $this->actingAs($resolver)->post(route('claims.resolve', $claim), [
            'outcome' => 'correct',
            'evidence_url' => 'https://example.com/signed-pilot-list',
        ]);

        $response->assertRedirect(route('claims.show', $claim));

        $this->assertSame('correct', $claim->fresh()->status);
        $this->assertSame(0, $before);
        $this->assertSame(100, Point::where('workos_id', $claim->claimant_workos_id)->where('league_id', $claim->league_id)->value('points'));

        $resolution = $claim->fresh()->latestResolution();
        $this->assertSame('https://example.com/signed-pilot-list', $resolution->evidence_url);
        $this->assertSame('resolved', $claim->fresh()->events()->orderBy('id', 'desc')->first()->event_type);
    }

    public function test_unresolved_after_deadline_scores_the_negative_rule(): void
    {
        $claim = Claim::where('claim_text', 'This league will resolve 10 claims by Dec 31.')->first();
        $resolver = User::where('workos_id', 'workos_seed_naomi')->first();

        $this->actingAs($resolver)->post(route('claims.resolve', $claim), [
            'outcome' => 'unresolved',
        ]);

        $this->assertSame('unresolved', $claim->fresh()->status);
        $this->assertSame(-50, Point::where('workos_id', $claim->claimant_workos_id)->where('league_id', $claim->league_id)->value('points'));
    }

    public function test_the_claimant_can_edit_their_claim(): void
    {
        $claimant = User::where('workos_id', 'workos_seed_prism')->first();
        $claim = Claim::where('claim_text', 'This community will sign 3 pilot members.')->first();

        $response = $this->actingAs($claimant)->put(route('claims.update', $claim), [
            'league' => 'prism-the-den',
            'claim_text' => 'This community will sign 4 pilot members.',
            'stake_points' => 60,
            'deadline' => '2026-12-20',
            'verification_method' => 'Signed pilot list',
            'evidence_note' => 'Two already signed.',
        ]);

        $response->assertRedirect(route('claims.show', $claim));
        $this->assertSame('This community will sign 4 pilot members.', $claim->fresh()->claim_text);
        $this->assertSame(60, $claim->fresh()->stake_points);
    }

    public function test_someone_else_cannot_edit_a_claim(): void
    {
        $claim = Claim::where('claim_text', 'This community will sign 3 pilot members.')->first();
        $outsider = $this->user('user_not_the_claimant');

        $this->actingAs($outsider)->get(route('claims.edit', $claim))->assertStatus(403);
        $this->actingAs($outsider)->put(route('claims.update', $claim), [
            'league' => 'prism-the-den',
            'claim_text' => 'Hijacked claim.',
            'stake_points' => 1,
            'deadline' => '2026-12-01',
            'verification_method' => 'Nothing',
        ])->assertStatus(403);

        $this->assertSame('This community will sign 3 pilot members.', $claim->fresh()->claim_text);
    }

    public function test_deleting_a_claim_removes_it_from_the_ledger(): void
    {
        $claimant = User::where('workos_id', 'workos_seed_dvaughn')->first();
        $claim = Claim::where('claim_text', 'This creator will publish 12 videos this month.')->first();

        $response = $this->actingAs($claimant)->delete(route('claims.delete', $claim));

        $response->assertRedirect(route('leaderboard'));
        $this->assertSame(4, Claim::count());
        $this->assertNull(Claim::find($claim->id));

        $leaderboardResponse = $this->get('/leaderboard');
        $leaderboardResponse->assertOk();
        $leaderboardResponse->assertDontSee('This creator will publish 12 videos this month.');
    }

    public function test_a_cancelled_league_is_read_only(): void
    {
        $owner = $this->user('user_cancelled_owner');

        $league = League::create([
            'name' => 'Cancelled League',
            'slug' => 'cancelled-league',
            'owner_workos_id' => $owner->workos_id,
            'status' => 'cancelled',
        ]);

        Member::create([
            'league_id' => $league->id,
            'workos_id' => $owner->workos_id,
            'role' => 'owner',
            'joined_at' => now(),
        ]);

        $response = $this->actingAs($owner)->post('/claims', [
            'league' => 'cancelled-league',
            'claim_text' => 'A claim in a cancelled league.',
            'stake_points' => 10,
            'deadline' => '2026-12-31',
            'verification_method' => 'Public artifact',
        ]);

        $response->assertRedirect(route('claims.create'));
        $response->assertSessionHas('error');
        $this->assertSame(5, Claim::count());
    }
}
