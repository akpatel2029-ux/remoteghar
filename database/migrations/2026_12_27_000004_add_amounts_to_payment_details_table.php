<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_details', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_details', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->default(0)->after('notes');
            }
            if (!Schema::hasColumn('payment_details', 'paid_amount')) {
                $table->decimal('paid_amount', 10, 2)->default(0)->after('total_amount');
            }
            if (!Schema::hasColumn('payment_details', 'remaining_amount')) {
                $table->decimal('remaining_amount', 10, 2)->default(0)->after('paid_amount');
            }
            if (!Schema::hasColumn('payment_details', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('admin_note');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_details', function (Blueprint $table) {
            $table->dropColumn(['total_amount', 'paid_amount', 'remaining_amount', 'paid_at']);
        });
    }
};
