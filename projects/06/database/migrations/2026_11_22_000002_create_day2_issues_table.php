<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Captured issues, triaged by type, severity, impact, effort and score.
     */
    public function up(): void
    {
        Schema::create('day2_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('day2_workspaces')->cascadeOnDelete();
            $table->string('title');
            $table->string('type')->default('bug');
            $table->string('severity')->default('medium');
            $table->string('impact')->default('nice-to-have');
            $table->string('effort')->default('medium');
            $table->integer('score')->default(0);
            $table->string('status')->default('open');
            $table->string('owner_name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['workspace_id', 'status']);
            $table->index(['workspace_id', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day2_issues');
    }
};
