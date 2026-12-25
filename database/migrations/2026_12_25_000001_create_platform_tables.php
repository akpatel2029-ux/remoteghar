<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('trainer')->after('is_admin'); // admin, trainer, client
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('users', 'languages')) {
                $table->string('languages')->nullable()->after('city');
            }
            if (!Schema::hasColumn('users', 'skills')) {
                $table->string('skills')->nullable()->after('languages');
            }
            if (!Schema::hasColumn('users', 'tier')) {
                $table->string('tier')->default('Bronze')->after('skills');
            }
            if (!Schema::hasColumn('users', 'certification_level')) {
                $table->unsignedTinyInteger('certification_level')->default(0)->after('tier');
            }
            if (!Schema::hasColumn('users', 'upi_id')) {
                $table->string('upi_id')->nullable()->after('certification_level');
            }
            if (!Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('upi_id');
            }
            if (!Schema::hasColumn('users', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('bio');
            }
        });

        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'language')) {
                $table->string('language')->default('Hindi / Multilingual')->after('category');
            }
            if (!Schema::hasColumn('projects', 'service_type')) {
                $table->string('service_type')->default('RLHF & Annotation')->after('language');
            }
            if (!Schema::hasColumn('projects', 'task_rate')) {
                $table->decimal('task_rate', 10, 2)->default(50.00)->after('service_type');
            }
        });

        Schema::table('queries', function (Blueprint $table) {
            if (!Schema::hasColumn('queries', 'persona_type')) {
                $table->string('persona_type')->default('general')->after('name');
            }
            if (!Schema::hasColumn('queries', 'company')) {
                $table->string('company')->nullable()->after('persona_type');
            }
            if (!Schema::hasColumn('queries', 'service_interest')) {
                $table->string('service_interest')->nullable()->after('company');
            }
        });

        if (!Schema::hasTable('task_assignments')) {
            Schema::create('task_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('task_id')->nullable()->constrained('upcoming_tasks')->nullOnDelete();
                $table->string('title');
                $table->text('instructions')->nullable();
                $table->enum('status', ['assigned', 'submitted', 'approved', 'rejected'])->default('assigned');
                $table->text('submission_text')->nullable();
                $table->string('submission_url')->nullable();
                $table->unsignedTinyInteger('qa_score')->nullable();
                $table->text('reviewer_notes')->nullable();
                $table->decimal('payout_amount', 10, 2)->default(0);
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payouts')) {
            Schema::create('payouts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->decimal('amount', 10, 2);
                $table->enum('method', ['UPI', 'IMPS', 'NEFT'])->default('UPI');
                $table->string('reference_no')->nullable();
                $table->enum('status', ['pending', 'processing', 'completed', 'rejected'])->default('pending');
                $table->text('notes')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('platform_notifications')) {
            Schema::create('platform_notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
                $table->string('title');
                $table->text('message');
                $table->string('type')->default('info'); // info, task, payout, certification, system
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('certifications')) {
            Schema::create('certifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->unsignedTinyInteger('level')->default(1);
                $table->string('language');
                $table->unsignedTinyInteger('score')->default(0);
                $table->enum('status', ['pending', 'passed', 'failed'])->default('pending');
                $table->string('certificate_code')->nullable()->unique();
                $table->timestamp('issued_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('gap_audits')) {
            Schema::create('gap_audits', function (Blueprint $table) {
                $table->id();
                $table->string('prompt');
                $table->text('diagnosis');
                $table->string('recommended_service');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog_posts')) {
            Schema::create('blog_posts', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('title');
                $table->string('category');
                $table->string('language_tag')->default('EN');
                $table->text('excerpt');
                $table->longText('content');
                $table->string('author')->default('Remote Ghar Research');
                $table->string('read_time')->default('5 min read');
                $table->boolean('is_published')->default(true);
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('gap_audits');
        Schema::dropIfExists('certifications');
        Schema::dropIfExists('platform_notifications');
        Schema::dropIfExists('payouts');
        Schema::dropIfExists('task_assignments');
    }
};
