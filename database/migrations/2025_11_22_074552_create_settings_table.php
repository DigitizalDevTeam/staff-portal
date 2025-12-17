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
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('site_name')->nullable();
                $table->string('logo_path')->nullable();
                $table->string('primary_email')->nullable();
                // Contact page details
                $table->text('contact_address')->nullable();
                $table->string('contact_phone')->nullable();
                $table->string('contact_email')->nullable();
                // Notification recipients stored as JSON array of emails
                $table->string('notification_recipients')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
