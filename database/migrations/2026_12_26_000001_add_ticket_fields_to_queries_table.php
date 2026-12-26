<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('queries', function (Blueprint $table) {
            if (!Schema::hasColumn('queries', 'ticket_id')) {
                $table->string('ticket_id', 32)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('queries', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable()->after('is_public');
            }
        });
    }

    public function down(): void
    {
        Schema::table('queries', function (Blueprint $table) {
            if (Schema::hasColumn('queries', 'resolved_at')) {
                $table->dropColumn('resolved_at');
            }
            if (Schema::hasColumn('queries', 'ticket_id')) {
                $table->dropColumn('ticket_id');
            }
        });
    }
};
