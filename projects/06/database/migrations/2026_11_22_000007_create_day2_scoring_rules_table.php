<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Scoring rules: score = severity * 3 + impact * 2 - effort.
     * The label/value map from projects/06/PRD.md ships on day one.
     */
    public function up(): void
    {
        Schema::create('day2_scoring_rules', function (Blueprint $table) {
            $table->id();
            $table->string('field');      // severity | impact | effort
            $table->string('label');     // critical, core, low, ...
            $table->integer('value');
            $table->timestamp('created_at')->useCurrent();
        });

        DB::table('day2_scoring_rules')->insert([
            ['field' => 'severity', 'label' => 'critical', 'value' => 3],
            ['field' => 'severity', 'label' => 'high', 'value' => 2],
            ['field' => 'severity', 'label' => 'medium', 'value' => 1],
            ['field' => 'severity', 'label' => 'low', 'value' => 0],
            ['field' => 'impact', 'label' => 'revenue', 'value' => 3],
            ['field' => 'impact', 'label' => 'retention', 'value' => 2],
            ['field' => 'impact', 'label' => 'usability', 'value' => 1],
            ['field' => 'impact', 'label' => 'nice-to-have', 'value' => 0],
            ['field' => 'effort', 'label' => 'low', 'value' => 0],
            ['field' => 'effort', 'label' => 'medium', 'value' => 1],
            ['field' => 'effort', 'label' => 'high', 'value' => 2],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('day2_scoring_rules');
    }
};
