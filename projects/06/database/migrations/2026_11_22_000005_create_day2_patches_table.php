<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Patch notes: what was shipped and which issue it closed.
     */
    public function up(): void
    {
        Schema::create('day2_patches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('day2_workspaces')->cascadeOnDelete();
            $table->foreignId('issue_id')->nullable()->constrained('day2_issues')->nullOnDelete();
            $table->text('patch_note');
            $table->date('shipped_at');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day2_patches');
    }
};
