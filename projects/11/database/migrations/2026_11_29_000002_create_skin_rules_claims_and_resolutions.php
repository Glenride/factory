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
     * Claims, resolutions, and the scoring rules the leaderboard is computed
     * from. Seed rows are the PRD's day-one data: five claims with real stakes
     * and two resolved outcomes.
     */
    public function up(): void
    {
        Schema::create('skin_rules', function (Blueprint $table) {
            $table->id();
            $table->string('outcome'); // 'correct', 'false', 'pending', 'unresolved'
            $table->integer('points');
            $table->timestamps();
            $table->unique('outcome');
        });

        Schema::create('skin_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_id')->constrained('skin_leagues')->cascadeOnDelete();
            $table->text('claim_text');
            $table->string('claimant_workos_id');
            $table->integer('stake_points')->default(0);
            $table->date('deadline')->nullable();
            $table->string('verification_method')->nullable();
            $table->text('evidence_note')->nullable();
            // 'pending', 'correct', 'false', 'unresolved'
            $table->string('status')->default('pending');
            $table->softDeletes();
            $table->timestamps();
            $table->index(['league_id', 'status']);
        });

        Schema::create('skin_resolutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('claim_id')->constrained('skin_claims')->cascadeOnDelete();
            $table->string('outcome');
            $table->string('evidence_url')->nullable();
            $table->timestamp('resolved_at');
        });

        foreach ([
            ['correct', 100],
            ['false', -100],
            ['pending', 0],
            ['unresolved', -50],
        ] as [$outcome, $points]) {
            DB::table('skin_rules')->insert([
                'outcome' => $outcome,
                'points' => $points,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $leagueId = DB::table('skin_leagues')->where('slug', 'prism-the-den')->value('id');

        $seedClaims = [
            [
                'claim_text' => 'This product will hit 10k users by June.',
                'claimant_workos_id' => 'workos_seed_naomi',
                'stake_points' => 50,
                'deadline' => '2026-06-30',
                'verification_method' => 'Public analytics screenshot',
                'evidence_note' => 'Screenshot of the dashboard, posted in the league.',
                'status' => 'correct',
            ],
            [
                'claim_text' => 'This creator will publish 12 videos this month.',
                'claimant_workos_id' => 'workos_seed_dvaughn',
                'stake_points' => 30,
                'deadline' => '2026-11-30',
                'verification_method' => 'Public video list',
                'evidence_note' => 'Channel upload list at the deadline.',
                'status' => 'false',
            ],
            [
                'claim_text' => 'This community will sign 3 pilot members.',
                'claimant_workos_id' => 'workos_seed_prism',
                'stake_points' => 40,
                'deadline' => '2026-12-15',
                'verification_method' => 'Signed pilot list',
                'evidence_note' => null,
                'status' => 'pending',
            ],
            [
                'claim_text' => 'This app will ship a working leaderboard by Dec 1.',
                'claimant_workos_id' => 'workos_seed_den',
                'stake_points' => 25,
                'deadline' => '2026-12-01',
                'verification_method' => 'GitHub commit log',
                'evidence_note' => null,
                'status' => 'pending',
            ],
            [
                'claim_text' => 'This league will resolve 10 claims by Dec 31.',
                'claimant_workos_id' => 'workos_seed_den',
                'stake_points' => 35,
                'deadline' => '2026-12-31',
                'verification_method' => 'Resolution report',
                'evidence_note' => null,
                'status' => 'pending',
            ],
        ];

        foreach ($seedClaims as $claim) {
            DB::table('skin_claims')->insert([
                'league_id' => $leagueId,
                'claim_text' => $claim['claim_text'],
                'claimant_workos_id' => $claim['claimant_workos_id'],
                'stake_points' => $claim['stake_points'],
                'deadline' => $claim['deadline'],
                'verification_method' => $claim['verification_method'],
                'evidence_note' => $claim['evidence_note'],
                'status' => $claim['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Two resolved outcomes (Correct and False), per the PRD success check.
        foreach ([
            ['This product will hit 10k users by June.', 'correct', 'https://example.com/analytics/10k-users'],
            ['This creator will publish 12 videos this month.', 'false', 'https://example.com/channel/videos'],
        ] as [$claimText, $outcome, $evidenceUrl]) {
            $claimId = DB::table('skin_claims')->where('claim_text', $claimText)->value('id');

            DB::table('skin_resolutions')->insert([
                'claim_id' => $claimId,
                'outcome' => $outcome,
                'evidence_url' => $evidenceUrl,
                'resolved_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skin_resolutions');
        Schema::dropIfExists('skin_claims');
        Schema::dropIfExists('skin_rules');
    }
};
