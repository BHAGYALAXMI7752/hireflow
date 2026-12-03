<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('ROLE_CANDIDATE')->index();
            $t->string('department')->nullable();
            $t->string('status')->default('active'); // active | invited | suspended
        });

        // "jobs" is reserved by Laravel's queue table, so job postings live in job_posts.
        Schema::create('job_posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('company');
            $t->string('department')->nullable();
            $t->string('location');
            $t->string('work_mode');          // Remote | Hybrid | Onsite
            $t->string('job_type')->default('Full-time');
            $t->string('experience_level');   // Fresher | 1-3 years | 3-5 years | 5+ years
            $t->string('skills')->nullable(); // comma separated
            $t->unsignedInteger('salary_min'); // LPA
            $t->unsignedInteger('salary_max');
            $t->text('description');
            $t->text('requirements')->nullable();
            $t->json('screening_questions')->nullable();
            $t->string('status')->default('open')->index(); // open | closed
            $t->foreignId('recruiter_id')->constrained('users')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('job_post_id')->constrained('job_posts')->cascadeOnDelete();
            $t->foreignId('candidate_id')->constrained('users')->cascadeOnDelete();
            $t->string('resume_url')->nullable();
            $t->json('screening_answers')->nullable();
            // applied | screening | technical | final | offer | rejected
            $t->string('stage')->default('applied')->index();
            $t->unsignedTinyInteger('rating')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->unique(['job_post_id', 'candidate_id']);
        });

        Schema::create('saved_jobs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('job_post_id')->constrained('job_posts')->cascadeOnDelete();
            $t->unique(['user_id', 'job_post_id']);
        });

        Schema::create('role_permissions', function (Blueprint $t) {
            $t->id();
            $t->string('role')->unique();
            $t->boolean('can_post_jobs')->default(false);
            $t->boolean('can_view_salary')->default(true);
            $t->boolean('can_approve_offers')->default(false);
            $t->boolean('can_manage_users')->default(false);
        });

        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('action');
            $t->string('target_entity')->nullable();
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['audit_logs', 'role_permissions', 'saved_jobs', 'applications', 'job_posts'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'department', 'status']));
    }
};
