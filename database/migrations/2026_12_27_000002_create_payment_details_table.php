<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_details', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('whatsapp', 40);
            $table->string('upi_id', 120);
            $table->string('bank_account', 120)->nullable();
            $table->string('ifsc_code', 40)->nullable();
            $table->string('project_name', 180)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 40)->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_details');
    }
};
