<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('candidate_application_id')->constrained('candidate_applications')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('placement_track_id')->constrained('placement_tracks')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('employer_id')->constrained('employers')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('agency_partner_id')->nullable()->constrained('agency_partners')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('job_position_id')->constrained('job_positions')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('country_id')->constrained('countries')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('status', [
                'offered', 'contract_signed', 'pre_departure',
                'sign_on', 'onboard', 'arrived', 'working',
                'extended', 'transferred', 'sign_off', 'contract_ended',
                'repatriated', 'returned', 'cancelled',
            ])->default('offered');
            $table->date('confirmed_start_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->foreignId('pic_user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index(['candidate_id', 'status'], 'idx_placements_cand_status');
            $table->index(['branch_id', 'placement_track_id', 'status'], 'idx_placements_branch_track');
            $table->index(['employer_id', 'status'], 'idx_placements_employer');
        });

        Schema::create('cruise_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->unique('uq_cruise_assign_placement')->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('cruise_ship_id')->constrained('cruise_ships')->restrictOnDelete()->cascadeOnUpdate();
            $table->date('joining_date')->nullable();
            $table->string('port_of_embarkation', 120)->nullable();
            $table->string('port_of_disembarkation', 120)->nullable();
            $table->foreignId('embarkation_country_id')->nullable()->constrained('countries')->nullOnDelete()->cascadeOnUpdate();
            $table->text('joining_itinerary')->nullable();
            $table->date('sign_on_date')->nullable();
            $table->date('sign_off_date')->nullable();
            $table->unsignedSmallInteger('rotation_number')->default(1);
            $table->timestamps();

            $table->index(['cruise_ship_id', 'joining_date'], 'idx_cruise_assign_ship_join');
        });

        Schema::create('hospitality_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->unique('uq_hosp_assign_placement')->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('hospitality_facility_id')->constrained('hospitality_facilities')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('work_city', 100)->nullable();
            $table->text('work_address')->nullable();
            $table->date('expected_start_date')->nullable();
            $table->date('probation_end_date')->nullable();
            $table->boolean('accommodation_provided')->default(false);
            $table->text('arrival_pickup_notes')->nullable();
            $table->timestamps();

            $table->index('hospitality_facility_id', 'idx_hosp_assign_facility');
        });

        Schema::create('placement_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('contract_number', 40)->unique('uq_placement_contracts_no');
            $table->unsignedSmallInteger('version_number')->default(1);
            $table->decimal('salary_amount', 15, 2);
            $table->foreignId('currency_id')->constrained('currencies')->restrictOnDelete()->cascadeOnUpdate();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedSmallInteger('duration_months')->nullable();
            $table->text('key_terms')->nullable();
            $table->timestamp('candidate_signed_at')->nullable();
            $table->timestamp('employer_signed_at')->nullable();
            $table->enum('status', ['draft', 'offered', 'signed', 'superseded', 'terminated', 'completed'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index(['placement_id', 'status'], 'idx_contracts_placement_status');
            $table->index(['end_date', 'status'], 'idx_contracts_end_date');
        });

        Schema::create('contract_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_contract_id')->constrained('placement_contracts')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('file_attachment_id')->constrained('file_attachments')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('document_label', 120);
            $table->unsignedSmallInteger('version_number')->default(1);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->index('placement_contract_id', 'idx_contract_docs_contract');
        });

        Schema::create('pre_departure_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->unique('uq_pre_dep_checklist_placement')->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('placement_track_id')->constrained('placement_tracks')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('briefing_completed_at')->nullable();
            $table->foreignId('briefing_officer_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->enum('readiness_status', ['incomplete', 'pending_approval', 'approved', 'overridden'])->default('incomplete');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pre_departure_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pre_departure_checklist_id')->constrained('pre_departure_checklists')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('item_code', 40);
            $table->string('item_name', 160);
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('is_completed')->default(false);
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('completed_at')->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index(['pre_departure_checklist_id', 'is_mandatory', 'is_completed'], 'idx_pre_dep_items_checklist');
        });

        Schema::create('departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('departure_number', 40)->unique('uq_departures_no');
            $table->enum('status', ['scheduled', 'ready_to_depart', 'departed', 'arrived', 'delayed', 'cancelled'])->default('scheduled');
            $table->dateTime('scheduled_departure_at')->nullable();
            $table->dateTime('actual_departure_at')->nullable();
            $table->dateTime('scheduled_arrival_at')->nullable();
            $table->dateTime('actual_arrival_at')->nullable();
            $table->string('origin_port_or_airport', 120)->nullable();
            $table->string('destination_port_or_airport', 120)->nullable();
            $table->string('emergency_contact_snapshot', 255)->nullable();
            $table->foreignId('pic_user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('status_reason', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('placement_id', 'idx_departures_placement');
            $table->index(['branch_id', 'status', 'scheduled_departure_at'], 'idx_departures_branch_sched');
        });

        Schema::create('travel_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departure_id')->constrained('departures')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedTinyInteger('segment_order')->default(1);
            $table->enum('transport_mode', ['flight', 'ferry', 'land', 'other'])->default('flight');
            $table->string('carrier_name', 100)->nullable();
            $table->string('flight_or_trip_number', 40)->nullable();
            $table->string('booking_reference', 64)->nullable();
            $table->string('departure_location', 120);
            $table->string('arrival_location', 120);
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');
            $table->foreignId('ticket_file_id')->nullable()->constrained('file_attachments')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index(['departure_id', 'segment_order'], 'idx_travel_details_dep');
        });

        Schema::create('post_placement_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->date('checkin_date');
            $table->enum('checkin_type', ['arrival_confirmation', 'start_work_confirmation', 'periodic_checkin', 'contract_review']);
            $table->string('worker_status_summary', 120);
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['placement_id', 'checkin_date'], 'idx_checkins_placement_date');
        });

        Schema::create('placement_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->date('reported_date');
            $table->enum('issue_category', ['welfare', 'contract', 'medical', 'employer_dispute', 'immigration', 'other']);
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->boolean('is_confidential')->default(true);
            $table->text('description');
            $table->text('resolution_notes')->nullable();
            $table->enum('status', ['open', 'investigating', 'resolved', 'escalated', 'closed'])->default('open');
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['placement_id', 'status'], 'idx_issues_placement_status');
        });

        Schema::create('repatriations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('repatriation_type', ['normal_completion', 'medical', 'early_termination', 'emergency', 'other']);
            $table->text('reason');
            $table->date('departure_date')->nullable();
            $table->date('arrival_date')->nullable();
            $table->string('origin_location', 120)->nullable();
            $table->string('destination_location', 120)->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('placement_id', 'idx_repatriations_placement');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repatriations');
        Schema::dropIfExists('placement_issues');
        Schema::dropIfExists('post_placement_checkins');
        Schema::dropIfExists('travel_details');
        Schema::dropIfExists('departures');
        Schema::dropIfExists('pre_departure_checklist_items');
        Schema::dropIfExists('pre_departure_checklists');
        Schema::dropIfExists('contract_documents');
        Schema::dropIfExists('placement_contracts');
        Schema::dropIfExists('hospitality_assignments');
        Schema::dropIfExists('cruise_assignments');
        Schema::dropIfExists('placements');
    }
};
