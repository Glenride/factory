<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ops Review requests (Ops Review plan only).
     */
    public function up(): void
    {
        Schema::create('day2_review_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('day2_workspaces')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('requested');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day2_review_requests');
    }
};
