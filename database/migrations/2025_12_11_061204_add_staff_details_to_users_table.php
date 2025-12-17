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
        Schema::table('users', function (Blueprint $table) {
            // Personal Details
            $table->date('date_of_birth')->nullable()->after('email');
            $table->string('phone')->nullable()->after('date_of_birth');
            $table->text('address')->nullable()->after('phone');
            $table->string('emergency_contact_name')->nullable()->after('address');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            
            // Employment Details
            $table->date('start_date')->nullable()->after('status');
            $table->string('job_role')->nullable()->after('start_date'); // Job title/position (different from user role)
            $table->string('staff_id')->nullable()->unique()->after('job_role'); // Staff ID number
            $table->decimal('pay_rate', 10, 2)->nullable()->after('staff_id');
            $table->string('work_type')->nullable()->after('pay_rate'); // full-time, part-time, contract, etc.
            $table->string('current_assignment')->nullable()->after('work_type');
            
            // Admin Only
            $table->text('internal_notes')->nullable()->after('current_assignment'); // Admin notes, not visible to staff
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'phone',
                'address',
                'emergency_contact_name',
                'emergency_contact_phone',
                'start_date',
                'job_role',
                'staff_id',
                'pay_rate',
                'work_type',
                'current_assignment',
                'internal_notes',
            ]);
        });
    }
};
