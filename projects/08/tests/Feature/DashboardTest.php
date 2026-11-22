<?php

namespace Tests\Feature;

use App\Models\Bruise;
use App\Models\Review;
use App\Models\ReviewSlot;
use App\Models\Rule;
use App\Models\Sprint;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_dashboard_shows_saved_bruises_sprint_and_review_status(): void
    {
        $user = User::factory()->create(['plan' => 'sprint']);
        $rule = Rule::query()->where('is_default', false)->first();

        Bruise::create([
            'user_id' => $user->id,
            'input_text' => 'I answer customer questions and route support tickets.',
            'matched_rule_id' => $rule->id,
        ]);

        $sprint = Sprint::create([
            'user_id' => $user->id,
            'chosen_path' => 'Become an escalation specialist.',
            'status' => 'draft',
        ]);

        Review::create([
            'user_id' => $user->id,
            'sprint_id' => $sprint->id,
            'slot_id' => ReviewSlot::query()->orderBy('id')->first()->id,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('I answer customer questions and route support tickets.');
        $response->assertSee('Become an escalation specialist.');
        $response->assertSee('draft');
    }

    public function test_the_dashboard_links_into_intake_billing_and_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee(route('billing'));
        $response->assertSee(route('settings'));
        $response->assertSee(route('home'));
    }
}
