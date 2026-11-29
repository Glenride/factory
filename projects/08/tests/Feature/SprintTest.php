<?php

namespace Tests\Feature;

use App\Models\Sprint;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SprintTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_a_free_account_cannot_open_the_sprint_worksheet(): void
    {
        $user = User::factory()->create(['plan' => 'free']);

        $response = $this->actingAs($user)->get('/sprint');

        $response->assertRedirect('/billing');
        $response->assertSessionHas('error', 'The sprint worksheet is part of the Sprint plan. Subscribe to unlock it.');
    }

    public function test_a_paid_account_creates_saves_and_submits_a_sprint(): void
    {
        $user = User::factory()->create(['plan' => 'sprint']);

        $response = $this->actingAs($user)->post('/sprint', [
            'chosen_path' => 'Move from report writer to decision-brief owner.',
        ]);

        $sprint = Sprint::query()->where('user_id', $user->id)->first();
        $this->assertNotNull($sprint);
        $this->assertSame('draft', $sprint->status);

        $response = $this->actingAs($user)->patch(route('sprint.update', $sprint), [
            'chosen_path' => 'Move from report writer to decision-brief owner.',
            'decision_brief' => 'Weekly status reports are table stakes; the decision behind them is not.',
            'evidence' => 'Three meetings this month where the report was read but the decision was missed.',
            'weekly_experiment' => 'Write one 1-page decision brief for a real meeting.',
            'due_date' => '2026-11-28',
        ]);

        $response->assertRedirect(route('sprint.show', $sprint));

        $sprint->refresh();
        $this->assertSame(
            'Weekly status reports are table stakes; the decision behind them is not.',
            $sprint->decision_brief
        );
        $this->assertSame('2026-11-28', $sprint->due_date->toDateString());

        $response = $this->actingAs($user)->post(route('sprint.submit', $sprint));

        $response->assertRedirect('/reviews');
        $this->assertSame('submitted', $sprint->fresh()->status);
    }

    public function test_submitting_without_a_decision_brief_is_refused(): void
    {
        $user = User::factory()->create(['plan' => 'sprint']);

        $sprint = Sprint::create([
            'user_id' => $user->id,
            'chosen_path' => 'x',
        ]);

        $response = $this->actingAs($user)->post(route('sprint.submit', $sprint));

        $response->assertRedirect(route('sprint.show', $sprint));
        $response->assertSessionHas('error', 'Write the decision brief before submitting the sprint.');
        $this->assertSame('draft', $sprint->fresh()->status);
    }

    public function test_the_sprint_pdf_is_rendered_from_the_stored_fields(): void
    {
        $user = User::factory()->create(['plan' => 'sprint']);

        $sprint = Sprint::create([
            'user_id' => $user->id,
            'chosen_path' => 'Move from report writer to decision-brief owner.',
            'decision_brief' => 'Own the decision, not the report.',
            'evidence' => 'Three meetings where nobody acted on the report.',
            'weekly_experiment' => 'Write one 1-page decision brief.',
            'due_date' => '2026-11-28',
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($user)->get(route('sprint.pdf', $sprint));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));

        $pdf = $response->getContent();

        $this->assertStringStartsWith('%PDF-1.4', $pdf);
        $this->assertStringContainsString('Bruise to Brief - sprint worksheet', $pdf);
        $this->assertStringContainsString('Own the decision, not the report.', $pdf);
        $this->assertStringContainsString('2026-11-28', $pdf);
        $this->assertStringContainsString('trailer', $pdf);
    }

    public function test_a_free_account_cannot_download_the_pdf(): void
    {
        $user = User::factory()->create(['plan' => 'free']);

        $sprint = Sprint::create(['user_id' => $user->id, 'chosen_path' => 'x']);

        $this->actingAs($user)->get(route('sprint.pdf', $sprint))->assertRedirect('/billing');
    }

    public function test_an_account_cannot_read_another_account_s_sprint(): void
    {
        $owner = User::factory()->create(['plan' => 'sprint']);
        $other = User::factory()->create(['plan' => 'sprint']);

        $sprint = Sprint::create(['user_id' => $owner->id, 'chosen_path' => 'x']);

        $this->actingAs($other)->get(route('sprint.show', $sprint))->assertNotFound();
    }
}
