<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\ReviewSlot;
use App\Models\Sprint;
use App\Models\User;
use App\Services\StripePayments;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\FakeStripePayments;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function paidUserWithSubmittedSprint(): User
    {
        $user = User::factory()->create(['plan' => 'review']);

        Sprint::create([
            'user_id' => $user->id,
            'chosen_path' => 'Become a decision analyst.',
            'decision_brief' => 'Own the decision, not the report.',
            'status' => 'submitted',
        ]);

        return $user;
    }

    public function test_the_booking_page_lists_the_pilot_slots(): void
    {
        $user = User::factory()->create(['plan' => 'review']);

        $response = $this->actingAs($user)->get('/reviews');

        $response->assertOk();
        $response->assertSee('Pilot review slots');
        $this->assertSame(3, ReviewSlot::count());
    }

    public function test_a_slot_is_held_and_stripe_checkout_starts(): void
    {
        $user = $this->paidUserWithSubmittedSprint();
        $slot = ReviewSlot::query()->orderBy('id')->first();
        $sprint = Sprint::query()->where('user_id', $user->id)->first();

        $this->app->bind(StripePayments::class, fn () => new FakeStripePayments());

        $response = $this->actingAs($user)->post('/reviews/book', [
            'slot_id' => $slot->id,
            'sprint_id' => $sprint->id,
        ]);

        $response->assertRedirect('https://checkout.stripe.com/c/pay/mock');

        $review = Review::query()->where('user_id', $user->id)->first();
        $this->assertNotNull($review);
        $this->assertSame('pending', $review->status);
        $this->assertSame($slot->id, $review->slot_id);
    }

    public function test_a_full_slot_is_refused_and_the_next_available_slot_is_named(): void
    {
        $user = $this->paidUserWithSubmittedSprint();
        $sprint = Sprint::query()->where('user_id', $user->id)->first();

        $taken = ReviewSlot::create(['slot_at' => now()->addDays(3), 'capacity' => 1, 'status' => 'open']);
        $open = ReviewSlot::create(['slot_at' => now()->addDays(5), 'capacity' => 1, 'status' => 'open']);

        Review::create([
            'user_id' => $user->id,
            'sprint_id' => $sprint->id,
            'slot_id' => $taken->id,
            'status' => 'confirmed',
        ]);

        $this->app->bind(StripePayments::class, fn () => new FakeStripePayments());

        $response = $this->actingAs($user)->post('/reviews/book', [
            'slot_id' => $taken->id,
            'sprint_id' => $sprint->id,
        ]);

        $response->assertRedirect('/reviews');
        $response->assertSessionHas('error', 'That slot is full. Next available: '.$open->slot_at->format('D, M j, Y').'.');

        // No booking was created for the full slot.
        $this->assertSame(1, Review::query()->where('user_id', $user->id)->count());
    }

    public function test_booking_is_refused_when_stripe_is_not_configured(): void
    {
        $user = $this->paidUserWithSubmittedSprint();
        $slot = ReviewSlot::query()->orderBy('id')->first();
        $sprint = Sprint::query()->where('user_id', $user->id)->first();

        $this->app->bind(StripePayments::class, fn () => new FakeStripePayments(configured: false));

        $response = $this->actingAs($user)->post('/reviews/book', [
            'slot_id' => $slot->id,
            'sprint_id' => $sprint->id,
        ]);

        $response->assertRedirect('/reviews');
        $response->assertSessionHas('error');
        $this->assertSame(0, Review::query()->where('user_id', $user->id)->count());
    }

    public function test_a_review_for_another_account_is_not_bookable(): void
    {
        $owner = $this->paidUserWithSubmittedSprint();
        $other = User::factory()->create(['plan' => 'review']);

        $sprint = Sprint::query()->where('user_id', $owner->id)->first();
        $slot = ReviewSlot::query()->orderBy('id')->first();

        $this->app->bind(StripePayments::class, fn () => new FakeStripePayments());

        $response = $this->actingAs($other)->post('/reviews/book', [
            'slot_id' => $slot->id,
            'sprint_id' => $sprint->id,
        ]);

        $response->assertRedirect('/reviews');
        $response->assertSessionHas('error', 'That sprint is not on your account.');
    }
}
