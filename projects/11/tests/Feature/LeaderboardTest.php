<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\League;
use App\Models\Member;
use App\Models\Point;
use App\Models\Resolution;
use App\Models\User;
use App\Services\Leaderboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaderboardTest extends TestCase
{
    use RefreshDatabase;

    protected function makeLeague(): League
    {
        User::firstOrCreate(
            ['workos_id' => 'sorter'],
            ['email' => 'sorter@example.com', 'display_name' => 'Sorter'],
        );

        $league = League::create([
            'name' => 'Sorting League',
            'slug' => 'sorting-league',
            'owner_workos_id' => 'sorter',
            'status' => 'active',
        ]);

        Member::create([
            'league_id' => $league->id,
            'workos_id' => 'sorter',
            'role' => 'owner',
            'joined_at' => now(),
        ]);

        return $league;
    }

    protected function standingClaim(League $league, string $claimant, string $status, string $deadline): void
    {
        $claim = Claim::create([
            'league_id' => $league->id,
            'claim_text' => $claimant.' claim: '.$status.' by '.$deadline,
            'claimant_workos_id' => $claimant,
            'stake_points' => 10,
            'deadline' => $deadline,
            'verification_method' => 'Public artifact',
            'status' => $status,
        ]);

        if ($status !== 'pending') {
            Resolution::create([
                'claim_id' => $claim->id,
                'outcome' => $status,
                'evidence_url' => null,
                'resolved_at' => now(),
            ]);
        }
    }

    public function test_the_leaderboard_sorts_by_points_then_resolved_then_deadline(): void
    {
        $league = $this->makeLeague();

        // Bob: 100 points, 2 resolved.
        Point::create(['workos_id' => 'p_bob', 'league_id' => $league->id, 'points' => 100]);
        $this->standingClaim($league, 'p_bob', 'correct', '2026-12-15');
        $this->standingClaim($league, 'p_bob', 'false', '2026-12-16');

        // Alice: 100 points, 1 resolved, later deadline than Dave.
        Point::create(['workos_id' => 'p_alice', 'league_id' => $league->id, 'points' => 100]);
        $this->standingClaim($league, 'p_alice', 'correct', '2026-06-30');

        // Dave: 100 points, 1 resolved, earlier deadline.
        Point::create(['workos_id' => 'p_dave', 'league_id' => $league->id, 'points' => 100]);
        $this->standingClaim($league, 'p_dave', 'correct', '2026-01-01');

        // Carol: 50 points.
        Point::create(['workos_id' => 'p_carol', 'league_id' => $league->id, 'points' => 50]);

        $standings = (new Leaderboard)->standings([$league->id]);

        $order = array_map(fn ($row) => $row->workos_id, $standings);

        $this->assertSame(['p_bob', 'p_dave', 'p_alice', 'p_carol'], $order);
        $this->assertSame(2, $standings[0]->resolved_claims);
        $this->assertSame('2026-12-15', $standings[0]->earliest_deadline);
    }

    public function test_the_leaderboard_can_be_filtered_by_league_and_status(): void
    {
        $league = $this->makeLeague();
        Point::create(['workos_id' => 'p_bob', 'league_id' => $league->id, 'points' => 100]);
        Point::create(['workos_id' => 'p_alice', 'league_id' => $league->id, 'points' => 50]);
        $this->standingClaim($league, 'p_bob', 'correct', '2026-12-15');
        $this->standingClaim($league, 'p_alice', 'false', '2026-12-16');

        $response = $this->actingAs(User::where('workos_id', 'sorter')->first())
            ->get('/leaderboard?league=sorting-league&status=false');

        $response->assertOk();
        $response->assertSee('p_alice');
        $response->assertDontSee('p_bob claim: correct by 2026-12-15');

        $publicResponse = $this->get('/leaderboard?league=prism-the-den');
        $publicResponse->assertOk();
        $publicResponse->assertSee('Prism / the Den Public League');
    }

    public function test_a_guest_cannot_open_a_private_league_leaderboard(): void
    {
        $league = $this->makeLeague();

        $response = $this->get('/leaderboard?league='.$league->slug);

        $response->assertRedirect('/leaderboard');
        $response->assertSessionHas('error');
    }

    public function test_a_member_can_open_their_private_league_leaderboard(): void
    {
        $league = $this->makeLeague();

        $user = User::firstOrCreate(['workos_id' => 'sorter'], ['display_name' => 'Sorter']);

        $response = $this->actingAs($user)->get('/leaderboard?league='.$league->slug);

        $response->assertOk();
        $response->assertSee('Sorting League');
    }

    public function test_the_leaderboard_exports_the_current_query_as_csv(): void
    {
        $league = $this->makeLeague();
        Point::create(['workos_id' => 'p_bob', 'league_id' => $league->id, 'points' => 100]);
        $this->standingClaim($league, 'p_bob', 'correct', '2026-12-15');

        $response = $this->actingAs(User::where('workos_id', 'sorter')->first())
            ->get('/leaderboard/export?league=sorting-league');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=utf-8');
        $csv = $response->getContent();
        $this->assertStringContainsString('name,workos_id,league,points,resolved_claims,claims,earliest_deadline', $csv);
        $this->assertStringContainsString('"p_bob",p_bob,"Sorting League",100,1,1,2026-12-15', $csv);
    }
}
