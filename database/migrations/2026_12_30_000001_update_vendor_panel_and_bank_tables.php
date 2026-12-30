<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'bank_account')) {
                $table->string('bank_account', 120)->nullable()->after('upi_id');
            }
            if (!Schema::hasColumn('users', 'ifsc_code')) {
                $table->string('ifsc_code', 40)->nullable()->after('bank_account');
            }
            if (!Schema::hasColumn('users', 'account_holder_name')) {
                $table->string('account_holder_name', 120)->nullable()->after('ifsc_code');
            }
            if (!Schema::hasColumn('users', 'bank_name')) {
                $table->string('bank_name', 120)->nullable()->after('account_holder_name');
            }
        });

        Schema::table('vendor_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_applications', 'bank_account')) {
                $table->string('bank_account', 120)->nullable()->after('upi_id');
            }
            if (!Schema::hasColumn('vendor_applications', 'ifsc_code')) {
                $table->string('ifsc_code', 40)->nullable()->after('bank_account');
            }
            if (!Schema::hasColumn('vendor_applications', 'account_holder_name')) {
                $table->string('account_holder_name', 120)->nullable()->after('ifsc_code');
            }
            if (!Schema::hasColumn('vendor_applications', 'bank_name')) {
                $table->string('bank_name', 120)->nullable()->after('account_holder_name');
            }
        });

        if (!Schema::hasTable('vendor_team_members')) {
            Schema::create('vendor_team_members', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('vendor_user_id')->index();
                $table->string('name', 120);
                $table->string('phone', 30)->nullable();
                $table->string('email', 150)->nullable();
                $table->string('role', 100)->nullable();
                $table->string('skills', 255)->nullable();
                $table->string('upi_id', 120)->nullable();
                $table->string('bank_account', 120)->nullable();
                $table->string('ifsc_code', 40)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('vendor_work_entries')) {
            Schema::create('vendor_work_entries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('vendor_user_id')->index();
                $table->unsignedBigInteger('vendor_team_member_id')->nullable()->index();
                $table->unsignedBigInteger('project_id')->nullable()->index();
                $table->string('worker_name', 120);
                $table->string('worker_upi', 120)->nullable();
                $table->string('work_title', 200);
                $table->text('work_data')->nullable();
                $table->date('work_date')->nullable();
                $table->decimal('amount', 10, 2)->default(0);
                $table->string('payment_status', 20)->default('due');
                $table->string('utr_ref', 120)->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_work_entries');
        Schema::dropIfExists('vendor_team_members');
    }
};
