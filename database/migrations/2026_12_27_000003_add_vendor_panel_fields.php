<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_applications', function (Blueprint $table) {
            $table->unsignedBigInteger('assigned_project_id')->nullable()->after('admin_note');
            $table->string('upi_id', 120)->nullable()->after('assigned_project_id');
        });
    }

    public function down(): void
    {
        Schema::table('vendor_applications', function (Blueprint $table) {
            $table->dropColumn(['assigned_project_id', 'upi_id']);
        });
    }
};
