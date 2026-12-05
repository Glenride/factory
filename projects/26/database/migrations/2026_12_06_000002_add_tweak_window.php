<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Order 02, item 4: a page carries the date its 30-day tweak window
     * closes, and each request is a row so only one can be made.
     */
    public function up(): void
    {
        Schema::table('am_pages', function (Blueprint $table) {
            $table->timestamp('tweak_until')->nullable()->after('published_at');
        });

        Schema::create('am_page_tweaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('am_pages')->cascadeDelete();
            $table->text('body');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('am_page_tweaks');

        Schema::table('am_pages', function (Blueprint $table) {
            $table->dropColumn('tweak_until');
        });
    }
};
