<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One app workspace: the thing the founder keeps running.
     */
    public function up(): void
    {
        Schema::create('day2_workspaces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('app_name')->nullable();
            $table->string('status')->default('unknown');
            $table->date('last_deploy_date')->nullable();
            $table->integer('error_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day2_workspaces');
    }
};
