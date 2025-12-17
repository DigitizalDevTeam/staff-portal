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
            $table->boolean('has_work_rights')->default(false)->after('resume');
            $table->string('work_rights_details')->nullable()->after('has_work_rights');
            $table->text('cover_message')->nullable()->after('work_rights_details');
            $table->boolean('gdpr_consent')->default(false)->after('cover_message');
            $table->timestamp('gdpr_consent_at')->nullable()->after('gdpr_consent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'has_work_rights',
                'work_rights_details',
                'cover_message',
                'gdpr_consent',
                'gdpr_consent_at'
            ]);
        });
    }
};
