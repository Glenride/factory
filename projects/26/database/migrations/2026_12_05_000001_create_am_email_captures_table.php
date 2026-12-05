<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PRD addendum v2 ladder: the plain template is given away for an
     * email address, and the free before/after mockup needs a contact
     * path. One row per email; the source records which page captured it.
     */
    public function up(): void
    {
        Schema::create('am_email_captures', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('source')->default('landing'); // landing | plain_check
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('am_email_captures');
    }
};
