<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 40);
            $table->string('email')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('source', 100)->default('Admin');
            $table->string('assigned_to', 120)->nullable();
            $table->string('status', 40)->default('new');
            $table->text('notes')->nullable();
            $table->unsignedInteger('call_count')->default(0);
            $table->timestamp('last_called_at')->nullable();
            $table->string('created_by', 120)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
