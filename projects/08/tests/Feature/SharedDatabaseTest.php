<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SharedDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_disconnected_mode_runs_the_app_on_local_sqlite(): void
    {
        $this->assertFalse((bool) config('factory.shared_db_enabled'));
        $this->assertSame('sqlite', config('database.default'));

        $response = $this->get('/');
        $response->assertOk();
        $response->assertDontSee('database connection unavailable');
    }

    public function test_the_db_status_command_reports_the_connection_state(): void
    {
        Artisan::call('factory:db-status');
        $output = Artisan::output();

        $this->assertStringContainsString('Shared database: DISCONNECTED (local mode)', $output);
        $this->assertStringContainsString('Database reachable: yes', $output);
        $this->assertStringContainsString('App users table: present', $output);
    }

    public function test_when_the_database_is_unreachable_the_app_still_renders_and_says_so(): void
    {
        // Point the connection at a database nothing is listening on: the app
        // must still render the landing page and tell the user what is wrong.
        $original = config('database.default');
        config(['database.default' => 'pgsql']);
        config(['database.connections.pgsql.host' => '127.0.0.1']);
        config(['database.connections.pgsql.port' => 5433]);
        config(['database.connections.pgsql.database' => 'app_08']);
        config(['database.connections.pgsql.username' => 'app_08']);
        config(['database.connections.pgsql.password' => 'not-set']);

        try {
            $html = view('welcome')->render();

            $this->assertStringContainsString('database connection unavailable', $html);
            $this->assertStringContainsString('SHARED_DB_ENABLED=false', $html);
        } finally {
            config(['database.default' => $original]);
        }
    }

    public function test_the_app_namespace_is_the_app_schema(): void
    {
        $this->assertSame('app_08', config('factory.schema'));
    }
}
