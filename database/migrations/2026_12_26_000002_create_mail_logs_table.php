<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mail_logs')) {
            Schema::create('mail_logs', function (Blueprint $table) {
                $table->id();
                $table->string('to_email');
                $table->string('subject');
                $table->string('type', 40)->default('general'); // welcome, certificate, ticket_created, ticket_solved
                $table->string('driver', 30)->default('smtp'); // smtp, apps_script, none
                $table->enum('status', ['passed', 'failed'])->default('passed');
                $table->text('error_message')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_logs');
    }
};
