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
     * Leaderboard points, Stripe subscription records, saved monthly reports,
     * and the audit trail for claims. Also seeds the day-one identities behind
     * the sample claims, the starting points, and the audit events.
     */
    public function up(): void
    {
        Schema::create('skin_points', function (Blueprint $table) {
            $table->id();
            $table->string('workos_id');
            $table->foreignId('league_id')->constrained('skin_leagues')->cascadeOnDelete();
            $table->integer('points')->default(0);
            $table->timestamps();
            $table->unique(['workos_id', 'league_id']);
        });

        Schema::create('skin_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_id')->constrained('skin_leagues')->cascadeOnDelete();
            $table->string('stripe_subscription_id')->nullable();
            $table->string('stripe_customer_id')->nullable();
            $table->string('plan'); // 'community' or 'pilot'
            // 'pending' (checkout started), 'active', 'failed', 'cancelled'
            $table->string('status')->default('pending');
            $table->timestamps();
            $table->index(['league_id', 'status']);
        });

        Schema::create('skin_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_id')->constrained('skin_leagues')->cascadeOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->timestamps();
            $table->string('csv_url');
        });

        Schema::create('skin_claim_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('claim_id')->constrained('skin_claims')->cascadeOnDelete();
            $table->string('event_type'); // 'created', 'updated', 'resolved', 'deleted'
            $table->string('actor_workos_id')->nullable();
            $table->timestamp('created_at');
        });

        foreach ([
            ['workos_seed_naomi', 'naomi@example.com', 'Naomi', 'paid'],
            ['workos_seed_dvaughn', 'd.vaughn@example.com', "D'Vaughn", 'free'],
            ['workos_seed_prism', 'prism@example.com', 'Prism', 'paid'],
            ['workos_seed_den', 'den@example.com', 'Den', 'paid'],
        ] as [$workosId, $email, $displayName, $role]) {
            DB::table('skin_users')->insert([
                'workos_id' => $workosId,
                'email' => $email,
                'display_name' => $displayName,
                'role' => $role,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $leagueId = DB::table('skin_leagues')->where('slug', 'prism-the-den')->value('id');

        foreach ([
            ['workos_seed_naomi', 100],
            ['workos_seed_dvaughn', -100],
            ['workos_seed_prism', 0],
            ['workos_seed_den', 0],
        ] as [$workosId, $points]) {
            DB::table('skin_points')->insert([
                'workos_id' => $workosId,
                'league_id' => $leagueId,
                'points' => $points,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach (DB::table('skin_claims')->get() as $claim) {
            DB::table('skin_claim_events')->insert([
                'claim_id' => $claim->id,
                'event_type' => 'created',
                'actor_workos_id' => $claim->claimant_workos_id,
                'created_at' => $claim->created_at,
            ]);
        }

        foreach (DB::table('skin_resolutions')->get() as $resolution) {
            DB::table('skin_claim_events')->insert([
                'claim_id' => $resolution->claim_id,
                'event_type' => 'resolved',
                'actor_workos_id' => DB::table('skin_members')->where('league_id', $leagueId)->where('role', 'owner')->value('workos_id'),
                'created_at' => $resolution->resolved_at,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skin_claim_events');
        Schema::dropIfExists('skin_reports');
        Schema::dropIfExists('skin_subscriptions');
        Schema::dropIfExists('skin_points');
    }
};
