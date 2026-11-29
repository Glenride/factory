<?php

namespace Tests\Feature;

use App\Models\Bruise;
use App\Models\Experiment;
use App\Models\Path;
use App\Models\Review;
use App\Models\ReviewSlot;
use App\Models\Sprint;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function accountWithData(): User
    {
        $user = User::factory()->create(['plan' => 'sprint']);

        $rule = \App\Models\Rule::query()->where('is_default', false)->first();

        $bruise = Bruise::create([
            'user_id' => $user->id,
            'input_text' => 'I write the weekly status report.',
            'job_context' => 'Operations analyst',
            'matched_rule_id' => $rule->id,
        ]);

        Path::create(['bruise_id' => $bruise->id, 'rule_id' => $rule->id, 'move_text' => 'Move from report writer to decision-brief owner.']);
        Experiment::create(['bruise_id' => $bruise->id, 'experiment_text' => 'Write one 1-page decision brief for a real meeting.']);

        $sprint = Sprint::create([
            'user_id' => $user->id,
            'bruise_id' => $bruise->id,
            'chosen_path' => 'Move from report writer to decision-brief owner.',
            'decision_brief' => 'Own the decision, not the report.',
            'status' => 'draft',
        ]);

        $slot = ReviewSlot::query()->orderBy('id')->first();

        Review::create([
            'user_id' => $user->id,
            'sprint_id' => $sprint->id,
            'slot_id' => $slot->id,
            'status' => 'confirmed',
        ]);

        return $user;
    }

    public function test_the_settings_page_shows_the_workos_profile_and_plan(): void
    {
        $user = User::factory()->create(['name' => 'Alicia Owens', 'email' => 'alicia@example.com', 'workos_id' => 'user_workos_alicia']);

        $response = $this->actingAs($user)->get('/settings');

        $response->assertOk();
        $response->assertSee('Alicia Owens');
        $response->assertSee('alicia@example.com');
    }

    public function test_the_display_name_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/settings', ['name' => 'Alicia O.']);

        $response->assertRedirect('/settings');
        $this->assertSame('Alicia O.', $user->fresh()->name);
    }

    public function test_export_returns_the_saved_app_data_as_json(): void
    {
        $user = $this->accountWithData();

        $response = $this->actingAs($user)->get('/settings/export');

        $response->assertOk();

        $data = $response->json();

        $this->assertSame($user->email, $data['account']['email']);
        $this->assertSame('sprint', $data['account']['plan']);
        $this->assertCount(1, $data['bruises']);
        $this->assertCount(1, $data['bruises'][0]['paths']);
        $this->assertCount(1, $data['sprints']);
        $this->assertCount(1, $data['reviews']);
    }

    public function test_deleting_the_account_removes_every_app_row_for_it(): void
    {
        $user = $this->accountWithData();
        $userId = $user->id;

        $response = $this->actingAs($user)->delete('/settings/delete');

        $response->assertRedirect('/');

        $this->assertSame(0, User::query()->where('id', $userId)->count());
        $this->assertSame(0, Bruise::query()->where('user_id', $userId)->count());
        $this->assertSame(0, Path::count());
        $this->assertSame(0, Experiment::count());
        $this->assertSame(0, Sprint::query()->where('user_id', $userId)->count());
        $this->assertSame(0, Review::query()->where('user_id', $userId)->count());
    }
}
