<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Status history: how the app is running right now, and when it last shipped.
     */
    public function up(): void
    {
        Schema::create('day2_status_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('day2_workspaces')->cascadeOnDelete();
            $table->string('status')->default('unknown');
            $table->date('last_deploy_date')->nullable();
            $table->integer('error_count')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day2_status_events');
    }
};
