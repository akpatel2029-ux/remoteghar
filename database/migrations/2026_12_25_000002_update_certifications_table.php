<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certifications', function (Blueprint $table) {
            if (!Schema::hasColumn('certifications', 'applicant_name')) {
                $table->string('applicant_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('certifications', 'applicant_email')) {
                $table->string('applicant_email')->nullable()->after('applicant_name');
            }
            if (!Schema::hasColumn('certifications', 'project_name')) {
                $table->string('project_name')->nullable()->after('language');
            }
        });
    }

    public function down(): void
    {
        Schema::table('certifications', function (Blueprint $table) {
            $table->dropColumn(['applicant_name', 'applicant_email', 'project_name']);
        });
    }
};
