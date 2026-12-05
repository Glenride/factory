<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_all_pages_and_non_admin_gets_404(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $owner = User::factory()->create();
        Page::create(['user_id' => $owner->id, 'title' => 'Fix bikes', 'status' => 'draft']);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Fix bikes');
        $this->actingAs($owner)->get('/admin')->assertNotFound();
        auth()->logout();
        $this->get('/admin')->assertRedirect('/login');
    }
}
