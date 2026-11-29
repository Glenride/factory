<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('app_08_users', function (Blueprint $table) {
            // Plan status: free, sprint, review. Paid plans unlock features.
            $table->string('plan')->default('free');
            // The last successful one-time payment, used for the receipt and
            // the refund link on the billing page.
            $table->string('stripe_payment_id')->nullable();
            $table->string('stripe_receipt_url')->nullable();
        });

        Schema::create('app_08_bruises', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('input_text');
            $table->text('job_context')->nullable();
            $table->unsignedBigInteger('matched_rule_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('app_08_users')->cascadeOnDelete();
            $table->foreign('matched_rule_id')->references('id')->on('app_08_rules')->nullOnDelete();
        });

        // One row per next move, so a bruise has three saved moves.
        Schema::create('app_08_paths', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bruise_id');
            $table->unsignedBigInteger('rule_id')->nullable();
            $table->text('move_text');
            $table->timestamps();

            $table->foreign('bruise_id')->references('id')->on('app_08_bruises')->cascadeOnDelete();
            $table->foreign('rule_id')->references('id')->on('app_08_rules')->nullOnDelete();
        });

        Schema::create('app_08_experiments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bruise_id');
            $table->text('experiment_text');
            $table->date('due_date')->nullable();
            $table->string('status')->default('open');
            $table->timestamps();

            $table->foreign('bruise_id')->references('id')->on('app_08_bruises')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_08_experiments');
        Schema::dropIfExists('app_08_paths');
        Schema::dropIfExists('app_08_bruises');
        Schema::table('app_08_users', function (Blueprint $table) {
            $table->dropColumn('plan');
        });
    }
};
