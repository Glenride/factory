<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Metric rows pasted from the founder's analytics dashboards.
     */
    public function up(): void
    {
        Schema::create('day2_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('day2_workspaces')->cascadeOnDelete();
            $table->date('date');
            $table->integer('active_users')->default(0);
            $table->decimal('retention', 8, 2)->nullable();
            $table->decimal('conversion', 8, 2)->nullable();
            $table->decimal('churn', 8, 2)->nullable();
            $table->string('source')->default('manual');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day2_metrics');
    }
};
