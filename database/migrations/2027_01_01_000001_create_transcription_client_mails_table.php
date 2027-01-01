<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('transcription_jobs', 'audio_share_token')) {
            Schema::table('transcription_jobs', function (Blueprint $table) {
                $table->string('audio_share_token', 64)->nullable()->after('project_id');
            });
        }

        if (!Schema::hasTable('transcription_client_mails')) {
            Schema::create('transcription_client_mails', function (Blueprint $table) {
                $table->id();
                $table->string('client_email');
                $table->string('client_name')->nullable();
                $table->string('subject');
                $table->text('message')->nullable();
                $table->text('job_ids_json');
                $table->text('audio_ids_text');
                $table->text('audio_links_json')->nullable();
                $table->text('json_filenames')->nullable();
                $table->string('status', 20)->default('passed');
                $table->string('driver', 30)->nullable();
                $table->text('error_message')->nullable();
                $table->foreignId('sent_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transcription_client_mails');
        if (Schema::hasColumn('transcription_jobs', 'audio_share_token')) {
            Schema::table('transcription_jobs', function (Blueprint $table) {
                $table->dropColumn('audio_share_token');
            });
        }
    }
};
