<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique('uq_employers_code');
            $table->string('name', 150);
            $table->enum('employer_type', ['cruise_line', 'hotel', 'resort', 'restaurant', 'hospitality_group', 'other']);
            $table->foreignId('country_id')->constrained('countries')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('address')->nullable();
            $table->string('contact_person_name', 120)->nullable();
            $table->string('contact_email', 150)->nullable();
            $table->string('contact_phone', 32)->nullable();
            $table->enum('verification_status', ['unverified', 'pending', 'verified', 'suspended'])->default('unverified');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('verified_at')->nullable();
            $table->date('agreement_start_date')->nullable();
            $table->date('agreement_end_date')->nullable();
            $table->string('source_info', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['employer_type', 'verification_status'], 'idx_employers_type_ver');
            $table->index('country_id', 'idx_employers_country');
        });

        Schema::create('agency_partners', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique('uq_agency_partners_code');
            $table->string('name', 150);
            $table->enum('partner_type', ['manning_agency', 'recruiting_partner', 'training_partner', 'other'])->default('manning_agency');
            $table->foreignId('country_id')->constrained('countries')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('contact_person_name', 120)->nullable();
            $table->string('contact_email', 150)->nullable();
            $table->string('contact_phone', 32)->nullable();
            $table->enum('verification_status', ['unverified', 'pending', 'verified', 'suspended'])->default('unverified');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('verified_at')->nullable();
            $table->date('agreement_start_date')->nullable();
            $table->date('agreement_end_date')->nullable();
            $table->string('source_info', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('verification_status', 'idx_agency_partners_ver');
        });

        Schema::create('cruise_ships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained('employers')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('ship_name', 150);
            $table->string('imo_number', 20)->nullable()->unique('uq_cruise_ships_imo');
            $table->foreignId('flag_country_id')->nullable()->constrained('countries')->nullOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('capacity_crew')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('employer_id', 'idx_cruise_ships_employer');
        });

        Schema::create('hospitality_facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained('employers')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('facility_name', 150);
            $table->enum('facility_type', ['hotel', 'resort', 'restaurant', 'villa', 'spa', 'other'])->default('hotel');
            $table->foreignId('country_id')->constrained('countries')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('city', 100);
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('employer_id', 'idx_hosp_fac_employer');
            $table->index(['country_id', 'city'], 'idx_hosp_fac_country_city');
        });

        Schema::create('job_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique('uq_job_orders_code');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('placement_track_id')->constrained('placement_tracks')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('employer_id')->constrained('employers')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('agency_partner_id')->nullable()->constrained('agency_partners')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('country_id')->constrained('countries')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('job_position_id')->constrained('job_positions')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('title', 160);
            $table->unsignedInteger('quota_needed')->default(1);
            $table->unsignedInteger('quota_filled')->default(0);
            $table->decimal('salary_min', 15, 2)->nullable();
            $table->decimal('salary_max', 15, 2)->nullable();
            $table->foreignId('currency_id')->constrained('currencies')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedSmallInteger('contract_duration_months')->nullable();
            $table->date('application_deadline')->nullable();
            $table->enum('status', ['draft', 'open', 'paused', 'filled', 'closed', 'cancelled'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['placement_track_id', 'status'], 'idx_job_orders_track_status');
            $table->index(['employer_id', 'status'], 'idx_job_orders_employer');
            $table->index('branch_id', 'idx_job_orders_branch');
        });

        Schema::create('job_order_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_order_id')->constrained('job_orders')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('requirement_type', ['education', 'experience', 'language', 'skill', 'certification', 'other']);
            $table->string('description', 255);
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();

            $table->index('job_order_id', 'idx_jo_req_job_order');
        });

        Schema::create('recruitment_stages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique('uq_recruitment_stages_code');
            $table->string('name', 80);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('sort_order', 'idx_recruitment_stages_sort');
        });

        Schema::create('candidate_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('job_order_id')->constrained('job_orders')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('current_stage_id')->constrained('recruitment_stages')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('status', ['applied', 'screening', 'interview_scheduled', 'assessed', 'shortlisted', 'offered', 'accepted', 'rejected', 'withdrawn'])->default('applied');
            $table->string('status_reason', 255)->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->foreignId('applied_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->unique(['candidate_id', 'job_order_id'], 'uq_cand_app_candidate_job');
            $table->index(['job_order_id', 'status'], 'idx_cand_app_job_status');
            $table->index(['branch_id', 'status'], 'idx_cand_app_branch_status');
        });

        Schema::create('candidate_stage_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_application_id')->constrained('candidate_applications')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('from_stage_id')->nullable()->constrained('recruitment_stages')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('to_stage_id')->constrained('recruitment_stages')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('notes')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['candidate_application_id', 'created_at'], 'idx_cand_stage_hist_app');
        });

        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_application_id')->constrained('candidate_applications')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('interview_type', ['internal', 'employer', 'partner', 'technical'])->default('internal');
            $table->dateTime('scheduled_at');
            $table->string('location_or_link', 255)->nullable();
            $table->string('interviewer_name', 120)->nullable();
            $table->foreignId('interviewer_user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->enum('status', ['scheduled', 'completed', 'rescheduled', 'no_show', 'cancelled'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('candidate_application_id', 'idx_interviews_app');
            $table->index(['scheduled_at', 'status'], 'idx_interviews_sched_status');
        });

        Schema::create('assessment_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_application_id')->constrained('candidate_applications')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('interview_id')->nullable()->constrained('interviews')->nullOnDelete()->cascadeOnUpdate();
            $table->enum('assessment_type', ['language', 'competency', 'medical_pre_screen', 'psychotest', 'other']);
            $table->decimal('score', 6, 2)->nullable();
            $table->decimal('max_score', 6, 2)->nullable();
            $table->enum('result', ['pass', 'fail', 'conditional']);
            $table->string('evaluator_name', 120)->nullable();
            $table->foreignId('evaluated_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('evaluated_at')->useCurrent();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('candidate_application_id', 'idx_assessments_app');
        });

        Schema::create('selection_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_application_id')->constrained('candidate_applications')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('decision', ['passed', 'waitlisted', 'rejected']);
            $table->text('reason');
            $table->foreignId('decided_by')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('decided_at')->useCurrent();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['candidate_application_id', 'decided_at'], 'idx_selection_dec_app');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('selection_decisions');
        Schema::dropIfExists('assessment_results');
        Schema::dropIfExists('interviews');
        Schema::dropIfExists('candidate_stage_histories');
        Schema::dropIfExists('candidate_applications');
        Schema::dropIfExists('recruitment_stages');
        Schema::dropIfExists('job_order_requirements');
        Schema::dropIfExists('job_orders');
        Schema::dropIfExists('hospitality_facilities');
        Schema::dropIfExists('cruise_ships');
        Schema::dropIfExists('agency_partners');
        Schema::dropIfExists('employers');
    }
};
