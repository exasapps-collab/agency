<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_requirement_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_type_id')->constrained('document_types')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('placement_track_id')->constrained('placement_tracks')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('job_position_id')->nullable()->constrained('job_positions')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('employer_id')->nullable()->constrained('employers')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('country_id')->nullable()->constrained('countries')->restrictOnDelete()->cascadeOnUpdate();
            $table->boolean('is_mandatory')->default(true);
            $table->unsignedSmallInteger('min_validity_days_before_departure')->nullable();
            $table->string('notes', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['placement_track_id', 'job_position_id', 'employer_id', 'country_id', 'is_active'], 'idx_doc_rules_lookup');
        });

        Schema::create('candidate_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('document_type_id')->constrained('document_types')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('document_number_encrypted')->nullable();
            $table->string('document_number_masked', 40)->nullable();
            $table->string('issuing_authority', 150)->nullable();
            $table->date('issued_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->foreignId('current_file_id')->constrained('file_attachments')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('version_number')->default(1);
            $table->enum('verification_status', ['pending_review', 'verified', 'revision_required', 'rejected', 'expired'])->default('pending_review');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index(['candidate_id', 'document_type_id'], 'idx_cand_docs_cand_type');
            $table->index(['verification_status', 'expiry_date'], 'idx_cand_docs_status_expiry');
        });

        Schema::create('document_verification_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_document_id')->constrained('candidate_documents')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('file_attachment_id')->constrained('file_attachments')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('version_number');
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32);
            $table->text('notes')->nullable();
            $table->foreignId('acted_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['candidate_document_id', 'created_at'], 'idx_doc_ver_hist_doc');
        });

        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique('uq_trainings_code');
            $table->string('title', 160);
            $table->enum('training_category', ['internal_agency', 'external_certification'])->default('internal_agency');
            $table->foreignId('placement_track_id')->nullable()->constrained('placement_tracks')->nullOnDelete()->cascadeOnUpdate();
            $table->string('provider_name', 150)->nullable();
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['training_category', 'placement_track_id'], 'idx_trainings_cat_track');
        });

        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('session_code', 40)->unique('uq_training_sessions_code');
            $table->string('instructor_name', 120)->nullable();
            $table->string('location', 160)->nullable();
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->unsignedSmallInteger('max_participants')->nullable();
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamps();

            $table->index(['start_datetime', 'status'], 'idx_training_sessions_date');
        });

        Schema::create('training_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_session_id')->constrained('training_sessions')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('attendance_status', ['registered', 'present', 'absent', 'excused'])->default('registered');
            $table->decimal('evaluation_score', 6, 2)->nullable();
            $table->enum('completion_status', ['enrolled', 'passed', 'failed', 'dropped'])->default('enrolled');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['training_session_id', 'candidate_id'], 'uq_training_part_sess_cand');
            $table->index('candidate_id', 'idx_training_part_cand');
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('training_participant_id')->nullable()->constrained('training_participants')->nullOnDelete()->cascadeOnUpdate();
            $table->enum('certificate_source', ['internal_training', 'official_authority']);
            $table->string('certificate_name', 160);
            $table->string('certificate_number', 100)->nullable();
            $table->string('issuing_body', 150);
            $table->date('issued_date');
            $table->date('expiry_date')->nullable();
            $table->foreignId('file_attachment_id')->nullable()->constrained('file_attachments')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['candidate_id', 'expiry_date'], 'idx_certificates_cand_expiry');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('training_participants');
        Schema::dropIfExists('training_sessions');
        Schema::dropIfExists('trainings');
        Schema::dropIfExists('document_verification_histories');
        Schema::dropIfExists('candidate_documents');
        Schema::dropIfExists('document_requirement_rules');
    }
};
