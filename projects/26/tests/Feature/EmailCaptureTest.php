<?php

namespace Tests\Feature;

use App\Models\EmailCapture;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EmailCaptureTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_landing_and_plain_check_pages_show_the_capture_form(): void
    {
        $this->get('/')->assertOk()->assertSee('Get the plain template, free.');

        $this->post('/plain-check', ['text' => 'A revolutionary platform.'])
            ->assertOk()
            ->assertSee('Get the plain template, free.');
    }

    public function test_a_valid_email_is_saved_with_its_source(): void
    {
        $this->post('/email-capture', ['email' => 'Maya@Example.com', 'source' => 'landing'])
            ->assertRedirect(route('home').'#email-capture')
            ->assertSessionHas('status');

        $capture = EmailCapture::first();
        $this->assertSame('maya@example.com', $capture->email);
        $this->assertSame('landing', $capture->source);
    }

    public function test_the_plain_check_source_is_recorded(): void
    {
        $this->post('/email-capture', ['email' => 'maya@example.com', 'source' => 'plain_check'])
            ->assertRedirect(route('plain-check'));

        $this->assertSame('plain_check', EmailCapture::first()->source);
    }

    public function test_an_invalid_email_is_rejected_and_not_saved(): void
    {
        $this->post('/email-capture', ['email' => 'not-an-email'])
            ->assertSessionHasErrors('email');

        $this->assertSame(0, EmailCapture::count());
    }

    public function test_a_duplicate_email_is_handled_without_a_second_row(): void
    {
        $this->post('/email-capture', ['email' => 'maya@example.com', 'source' => 'landing']);
        $this->post('/email-capture', ['email' => 'maya@example.com', 'source' => 'plain_check'])
            ->assertRedirect(route('plain-check'))
            ->assertSessionHas('status', 'That email is already on the list.');

        $this->assertSame(1, EmailCapture::count());
        $this->assertSame('landing', EmailCapture::first()->source);
    }

    public function test_a_signed_in_user_can_see_the_captured_emails(): void
    {
        EmailCapture::create(['email' => 'maya@example.com', 'source' => 'plain_check']);
        $user = \App\Models\User::create(['name' => 'Maya', 'email' => 'owner@example.com']);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Email captures')
            ->assertSee('maya@example.com');
    }
}
