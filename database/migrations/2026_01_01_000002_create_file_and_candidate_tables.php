<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('file_attachments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique('uq_file_attachments_uuid');
            $table->string('disk', 32)->default('private');
            $table->string('storage_path', 255);
            $table->string('original_name', 255);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size_bytes');
            $table->char('sha256_checksum', 64)->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->index('uploaded_by', 'idx_file_attachments_uploaded_by');
        });

        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique('uq_candidates_user')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('registration_number', 40)->unique('uq_candidates_reg_no');
            $table->string('full_name', 150);
            $table->foreignId('photo_file_id')->nullable()->constrained('file_attachments')->nullOnDelete()->cascadeOnUpdate();
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->foreignId('nationality_country_id')->constrained('countries')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('national_id_encrypted')->nullable();
            $table->string('national_id_masked', 32)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone_primary', 32)->nullable();
            $table->foreignId('placement_track_id')->constrained('placement_tracks')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('preferred_position_id')->nullable()->constrained('job_positions')->nullOnDelete()->cascadeOnUpdate();
            $table->string('referral_source', 120)->nullable();
            $table->foreignId('status_id')->constrained('candidate_statuses')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('status_reason', 255)->nullable();
            $table->foreignId('registered_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['branch_id', 'status_id'], 'idx_candidates_branch_status');
            $table->index(['placement_track_id', 'status_id'], 'idx_candidates_track_status');
            $table->index('full_name', 'idx_candidates_full_name');
            $table->index('email', 'idx_candidates_email');
        });

        Schema::create('candidate_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('from_status_id')->nullable()->constrained('candidate_statuses')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('to_status_id')->constrained('candidate_statuses')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('reason', 255)->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['candidate_id', 'created_at'], 'idx_cand_status_hist_cand');
        });

        Schema::create('candidate_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('privacy_policy_version', 32);
            $table->string('purpose', 255);
            $table->enum('consent_method', ['portal_digital', 'signed_form'])->default('portal_digital');
            $table->timestamp('consented_at');
            $table->timestamp('revoked_at')->nullable();
            $table->string('revocation_reason', 255)->nullable();
            $table->foreignId('consent_file_id')->nullable()->constrained('file_attachments')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('ip_address', 45)->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['candidate_id', 'consented_at'], 'idx_cand_consents_cand');
        });

        Schema::create('candidate_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('contact_type', ['mobile', 'whatsapp', 'email', 'other']);
            $table->string('contact_value', 150);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index('candidate_id', 'idx_cand_contacts_cand');
        });

        Schema::create('candidate_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('address_type', ['domicile', 'id_card', 'other'])->default('domicile');
            $table->text('address_line');
            $table->string('city', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->foreignId('country_id')->constrained('countries')->restrictOnDelete()->cascadeOnUpdate();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index('candidate_id', 'idx_cand_addresses_cand');
        });

        Schema::create('candidate_emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('name', 150);
            $table->string('relationship', 64);
            $table->string('phone', 32);
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_primary')->default(true);
            $table->timestamps();

            $table->index('candidate_id', 'idx_cand_emergency_cand');
        });

        Schema::create('candidate_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('level', 64);
            $table->string('institution_name', 150);
            $table->string('major', 120)->nullable();
            $table->unsignedSmallInteger('start_year')->nullable();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->string('gpa_or_grade', 20)->nullable();
            $table->timestamps();

            $table->index('candidate_id', 'idx_cand_educations_cand');
        });

        Schema::create('candidate_work_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('company_name', 150);
            $table->enum('industry_type', ['cruise_ship', 'hospitality', 'other'])->default('other');
            $table->string('vessel_or_facility_name', 150)->nullable();
            $table->string('position_title', 120);
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete()->cascadeOnUpdate();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('responsibilities')->nullable();
            $table->timestamps();

            $table->index('candidate_id', 'idx_cand_exp_cand');
        });

        Schema::create('candidate_languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('language_name', 64);
            $table->enum('proficiency_level', ['basic', 'intermediate', 'advanced', 'fluent', 'native']);
            $table->string('assessment_score', 32)->nullable();
            $table->foreignId('assessed_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('assessed_at')->nullable();
            $table->timestamps();

            $table->index('candidate_id', 'idx_cand_lang_cand');
        });

        Schema::create('candidate_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('skill_name', 100);
            $table->string('proficiency_level', 40)->nullable();
            $table->unsignedTinyInteger('years_experience')->nullable();
            $table->timestamps();

            $table->index('candidate_id', 'idx_cand_skills_cand');
        });

        Schema::create('candidate_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('note_category', ['general', 'screening', 'sensitive', 'compliance'])->default('general');
            $table->enum('visibility', ['staff_internal', 'restricted_manager'])->default('staff_internal');
            $table->text('content');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index(['candidate_id', 'visibility'], 'idx_cand_notes_cand_vis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_notes');
        Schema::dropIfExists('candidate_skills');
        Schema::dropIfExists('candidate_languages');
        Schema::dropIfExists('candidate_work_experiences');
        Schema::dropIfExists('candidate_educations');
        Schema::dropIfExists('candidate_emergency_contacts');
        Schema::dropIfExists('candidate_addresses');
        Schema::dropIfExists('candidate_contacts');
        Schema::dropIfExists('candidate_consents');
        Schema::dropIfExists('candidate_status_histories');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('file_attachments');
    }
};
