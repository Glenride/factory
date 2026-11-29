<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Keyword rules that classify an issue as bug, improvement or experiment.
     * The keyword map from projects/06/PRD.md ships on day one.
     */
    public function up(): void
    {
        Schema::create('day2_keyword_rules', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('keyword');
            $table->timestamp('created_at')->useCurrent();
        });

        DB::table('day2_keyword_rules')->insert([
            ['type' => 'bug', 'keyword' => 'crash'],
            ['type' => 'bug', 'keyword' => 'error'],
            ['type' => 'bug', 'keyword' => 'broken'],
            ['type' => 'bug', 'keyword' => 'fails'],
            ['type' => 'bug', 'keyword' => 'slow'],
            ['type' => 'bug', 'keyword' => 'deploy'],
            ['type' => 'bug', 'keyword' => 'login'],
            ['type' => 'bug', 'keyword' => 'missing'],
            ['type' => 'bug', 'keyword' => 'churn'],
            ['type' => 'improvement', 'keyword' => 'ux'],
            ['type' => 'improvement', 'keyword' => 'copy'],
            ['type' => 'improvement', 'keyword' => 'onboarding'],
            ['type' => 'improvement', 'keyword' => 'navigation'],
            ['type' => 'improvement', 'keyword' => 'polish'],
            ['type' => 'improvement', 'keyword' => 'speed'],
            ['type' => 'improvement', 'keyword' => 'clarity'],
            ['type' => 'experiment', 'keyword' => 'test'],
            ['type' => 'experiment', 'keyword' => 'variant'],
            ['type' => 'experiment', 'keyword' => 'funnel'],
            ['type' => 'experiment', 'keyword' => 'conversion'],
            ['type' => 'experiment', 'keyword' => 'retention'],
            ['type' => 'experiment', 'keyword' => 'referral'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('day2_keyword_rules');
    }
};
