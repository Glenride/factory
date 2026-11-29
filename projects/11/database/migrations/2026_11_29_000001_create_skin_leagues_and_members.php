<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Leagues and membership. The public sample league (free tier) and its
     * founding members are seed rows: the PRD ships seed data on day one, and
     * putting it here means the app is populated right after `migrate`, with
     * no extra seeder step.
     */
    public function up(): void
    {
        Schema::create('skin_leagues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('owner_workos_id')->nullable();
            $table->string('stripe_customer_id')->nullable();
            // 'public' = free sample league, 'active' = paid private league,
            // 'cancelled' = read-only after a cancelled subscription.
            $table->string('status')->default('public');
            $table->timestamps();
        });

        Schema::create('skin_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_id')->constrained('skin_leagues')->cascadeOnDelete();
            $table->string('workos_id');
            $table->string('role')->default('member'); // 'owner' or 'member'
            $table->timestamp('joined_at');
            $table->unique(['league_id', 'workos_id']);
        });

        // Day-one seed: the public sample league and its members.
        DB::table('skin_leagues')->insert([
            'name' => 'Prism / the Den Public League',
            'slug' => 'prism-the-den',
            'owner_workos_id' => 'workos_seed_naomi',
            'status' => 'public',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $leagueId = DB::table('skin_leagues')->where('slug', 'prism-the-den')->value('id');

        foreach ([
            ['workos_seed_naomi', 'owner'],
            ['workos_seed_dvaughn', 'member'],
            ['workos_seed_prism', 'member'],
            ['workos_seed_den', 'member'],
        ] as [$workosId, $role]) {
            DB::table('skin_members')->insert([
                'league_id' => $leagueId,
                'workos_id' => $workosId,
                'role' => $role,
                'joined_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skin_members');
        Schema::dropIfExists('skin_leagues');
    }
};
