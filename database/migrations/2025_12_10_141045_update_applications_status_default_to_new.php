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
        Schema::table('applications', function (Blueprint $table) {
            // Update default value for status column
            $table->string('status')->default('new')->change();
        });
        
        // Update existing records with 'pending' status to 'new'
        \DB::table('applications')
            ->where('status', 'pending')
            ->orWhereNull('status')
            ->update(['status' => 'new']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
        });
        
        // Revert 'new' back to 'pending'
        \DB::table('applications')
            ->where('status', 'new')
            ->update(['status' => 'pending']);
    }
};
