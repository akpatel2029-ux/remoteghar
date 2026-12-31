<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transcription_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transcription_job_id')->constrained('transcription_jobs')->cascadeOnDelete();
            $table->unsignedInteger('segment_id');
            $table->float('start');
            $table->float('end');
            $table->float('duration_seconds');
            $table->string('speaker_id', 60)->default('speaker_1');
            $table->text('original_text');
            $table->text('corrected_text')->nullable();
            $table->json('tags_json')->nullable();
            $table->json('corrected_tags_json')->nullable();
            $table->decimal('hourly_rate', 10, 2)->default(300.00);
            $table->decimal('earned_amount', 10, 2)->default(0.00);
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('share_token', 64)->nullable()->index();
            $table->string('status', 30)->default('open')->index(); // open, assigned, submitted, approved, rejected
            $table->text('user_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transcription_tasks');
    }
};
