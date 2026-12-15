<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 64)->unique('uq_roles_name');
            $table->string('display_name', 100);
            $table->string('description', 255)->nullable();
            $table->enum('scope', ['global', 'branch', 'self'])->default('branch');
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique('uq_permissions_name');
            $table->string('module', 64);
            $table->string('display_name', 120);
            $table->string('description', 255)->nullable();
            $table->timestamps();

            $table->index('module', 'idx_permissions_module');
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->primary(['role_id', 'user_id']);
            $table->index('user_id', 'idx_role_user_user');
            $table->index('branch_id', 'idx_role_user_branch');
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete()->cascadeOnUpdate();

            $table->primary(['permission_id', 'role_id']);
            $table->index('role_id', 'idx_permission_role_role');
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->char('iso_code_2', 2)->unique('uq_countries_iso2');
            $table->char('iso_code_3', 3)->unique('uq_countries_iso3');
            $table->string('name', 100);
            $table->string('phone_code', 10)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('name', 'idx_countries_name');
        });

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->char('code', 3)->unique('uq_currencies_code');
            $table->string('name', 64);
            $table->string('symbol', 10);
            $table->unsignedTinyInteger('decimal_places')->default(2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('placement_tracks', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique('uq_placement_tracks_code');
            $table->string('name', 80);
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_track_id')->constrained('placement_tracks')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('code', 32)->unique('uq_departments_code');
            $table->string('name', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('placement_track_id', 'idx_departments_track');
        });

        Schema::create('job_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('code', 40)->unique('uq_job_positions_code');
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('department_id', 'idx_job_positions_dept');
        });

        Schema::create('candidate_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique('uq_candidate_statuses_code');
            $table->string('name', 80);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_terminal')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('sort_order', 'idx_candidate_statuses_sort');
        });

        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique('uq_document_types_code');
            $table->string('name', 120);
            $table->enum('category', ['identity', 'travel', 'maritime', 'medical', 'education', 'employment', 'visa', 'consent', 'other'])->default('other');
            $table->boolean('has_expiry')->default(false);
            $table->unsignedSmallInteger('expiry_reminder_days')->default(60);
            $table->boolean('is_sensitive')->default(false);
            $table->boolean('requires_masking')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category', 'idx_document_types_category');
        });

        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique('uq_fee_types_code');
            $table->string('name', 120);
            $table->enum('default_bill_to', ['candidate', 'employer', 'agency_partner'])->default('candidate');
            $table->boolean('is_refundable')->default(false);
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('document_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('sequence_key', 80)->unique('uq_document_sequences_key');
            $table->string('prefix', 40);
            $table->unsignedBigInteger('current_value')->default(0);
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key', 100)->unique('uq_system_settings_key');
            $table->text('setting_value')->nullable();
            $table->enum('value_type', ['string', 'integer', 'boolean', 'json'])->default('string');
            $table->string('group_name', 64)->default('general');
            $table->string('description', 255)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('updated_at')->nullable();

            $table->index('group_name', 'idx_system_settings_group');
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete()->cascadeOnUpdate();
            $table->string('event', 80);
            $table->string('auditable_type', 120)->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at'], 'idx_activity_logs_user');
            $table->index(['branch_id', 'created_at'], 'idx_activity_logs_branch');
            $table->index(['auditable_type', 'auditable_id'], 'idx_activity_logs_auditable');
            $table->index(['event', 'created_at'], 'idx_activity_logs_event');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('document_sequences');
        Schema::dropIfExists('fee_types');
        Schema::dropIfExists('document_types');
        Schema::dropIfExists('candidate_statuses');
        Schema::dropIfExists('job_positions');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('placement_tracks');
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
