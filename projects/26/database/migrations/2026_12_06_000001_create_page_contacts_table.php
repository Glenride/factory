<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Proof numbers (Order 02, item 1): every contact-form submission on a
     * published page is one row, so the owner sees views and messages
     * without an external analytics vendor.
     */
    public function up(): void
    {
        Schema::create('am_page_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('am_pages')->cascadeDelete();
            $table->string('name');
            $table->string('email');
            $table->text('message');
            $table->timestamp('created_at')->useCurrent();
            $table->index(['page_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('am_page_contacts');
    }
};
