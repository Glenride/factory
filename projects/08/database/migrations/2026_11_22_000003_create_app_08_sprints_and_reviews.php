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
        Schema::create('app_08_sprints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('bruise_id')->nullable();
            $table->text('chosen_path')->nullable();
            $table->text('decision_brief')->nullable();
            $table->text('evidence')->nullable();
            $table->text('weekly_experiment')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('app_08_users')->cascadeOnDelete();
            $table->foreign('bruise_id')->references('id')->on('app_08_bruises')->cascadeOnDelete();
        });

        Schema::create('app_08_review_slots', function (Blueprint $table) {
            $table->id();
            $table->dateTime('slot_at');
            $table->integer('capacity')->default(1);
            $table->string('status')->default('open');
            $table->timestamps();
        });

        Schema::create('app_08_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('sprint_id')->nullable();
            $table->unsignedBigInteger('slot_id')->nullable();
            $table->string('status')->default('pending');
            $table->string('stripe_payment_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('app_08_users')->cascadeOnDelete();
            $table->foreign('sprint_id')->references('id')->on('app_08_sprints')->cascadeOnDelete();
            $table->foreign('slot_id')->references('id')->on('app_08_review_slots')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_08_reviews');
        Schema::dropIfExists('app_08_review_slots');
        Schema::dropIfExists('app_08_sprints');
    }
};
