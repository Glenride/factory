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
        // Deterministic rules. Rows are matched in insertion order; the
        // row flagged is_default is used when no keyword matches.
        Schema::create('app_08_rules', function (Blueprint $table) {
            $table->id();
            $table->string('keyword_match')->default('');
            $table->text('pattern_part');
            $table->text('human_part');
            $table->json('next_moves_json');
            $table->text('experiment');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // Stripe plan metadata for this app (Free, Sprint, Review).
        Schema::create('app_08_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('price_cents');
            $table->string('type')->default('one-time');
            $table->string('stripe_product_id')->nullable();
            $table->string('stripe_price_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_08_plans');
        Schema::dropIfExists('app_08_rules');
    }
};
