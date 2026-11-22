<?php

namespace Tests\Feature;

use App\Models\Bruise;
use App\Models\Experiment;
use App\Models\Path;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BruiseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_landing_page_offers_a_bruise_run(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Find my real skill');
        $response->assertSee('Bruise to Brief');
    }

    public function test_a_visitor_can_view_the_rule_rows(): void
    {
        $response = $this->get('/rules');

        $response->assertOk();
        $response->assertSee('customer questions, support, tickets');
        $response->assertSee('no match (default)');
    }

    public function test_a_guest_runs_a_bruise_and_nothing_is_saved(): void
    {
        $response = $this->post('/bruise', [
            'bruise_input' => 'I write the weekly status report every Friday.',
        ]);

        $response->assertOk();
        $response->assertSee('What still needs a person');
        $response->assertSee('Framing decisions, choosing what matters');
        $response->assertSee('Not saved — this is a guest lookup');

        $this->assertSame(0, Bruise::count());
        $this->assertSame(0, Path::count());
        $this->assertSame(0, Experiment::count());
    }

    public function test_a_signed_in_user_has_the_bruise_paths_and_experiment_saved(): void
    {
        $user = User::factory()->create(['plan' => 'free']);

        $response = $this->actingAs($user)->post('/bruise', [
            'bruise_input' => 'I answer customer questions and route support tickets.',
            'job_context' => 'Support lead at a 40-person SaaS company',
        ]);

        $bruise = Bruise::query()->where('user_id', $user->id)->first();

        $this->assertNotNull($bruise);
        $this->assertSame('customer questions, support, tickets', $bruise->rule->keyword_match);
        $this->assertSame(3, $bruise->paths->count());
        $this->assertSame(1, $bruise->experiments->count());

        $response = $this->actingAs($user)->get(route('bruise.show', $bruise));

        $response->assertOk();
        $response->assertSee('Become an escalation specialist.');
        $response->assertSee('Handle one complex customer exception');
    }

    public function test_a_user_cannot_open_another_user_s_bruise(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $bruise = Bruise::create([
            'user_id' => $owner->id,
            'input_text' => 'I write status reports.',
            'matched_rule_id' => null,
        ]);

        $this->actingAs($other)->get(route('bruise.show', $bruise))->assertNotFound();
    }

    public function test_a_bruise_needs_an_input(): void
    {
        $response = $this->post('/bruise', ['bruise_input' => '']);

        $response->assertSessionHas('errors');
    }
}
