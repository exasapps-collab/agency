<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 40)->unique('uq_invoices_no');
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('bill_to_type', ['candidate', 'employer', 'agency_partner']);
            $table->foreignId('candidate_id')->nullable()->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('employer_id')->nullable()->constrained('employers')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('agency_partner_id')->nullable()->constrained('agency_partners')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('placement_id')->nullable()->constrained('placements')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('currency_id')->constrained('currencies')->restrictOnDelete()->cascadeOnUpdate();
            $table->date('issue_date');
            $table->date('due_date');
            $table->decimal('subtotal_amount', 15, 2)->default(0.00);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->decimal('paid_amount', 15, 2)->default(0.00);
            $table->enum('status', ['draft', 'issued', 'partially_paid', 'paid', 'overdue', 'voided'])->default('draft');
            $table->string('policy_reference', 150)->nullable();
            $table->text('notes')->nullable();
            $table->string('void_reason', 255)->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('voided_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index(['branch_id', 'status', 'due_date'], 'idx_invoices_branch_status_due');
            $table->index(['candidate_id', 'status'], 'idx_invoices_candidate');
            $table->index(['employer_id', 'status'], 'idx_invoices_employer');
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('fee_type_id')->constrained('fee_types')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('description', 255);
            $table->decimal('quantity', 10, 2)->default(1.00);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('line_total', 15, 2);
            $table->string('approval_basis', 150)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('invoice_id', 'idx_invoice_items_inv');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number', 40)->unique('uq_payments_no');
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('payer_type', ['candidate', 'employer', 'agency_partner']);
            $table->foreignId('candidate_id')->nullable()->constrained('candidates')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('employer_id')->nullable()->constrained('employers')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('agency_partner_id')->nullable()->constrained('agency_partners')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('currency_id')->constrained('currencies')->restrictOnDelete()->cascadeOnUpdate();
            $table->decimal('amount', 15, 2);
            $table->date('payment_date');
            $table->enum('payment_method', ['bank_transfer', 'cash', 'virtual_account', 'card', 'other']);
            $table->string('transaction_reference', 120)->nullable();
            $table->foreignId('proof_file_id')->nullable()->constrained('file_attachments')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('status', ['pending_verification', 'posted', 'voided', 'refunded'])->default('pending_verification');
            $table->foreignId('reversal_of_payment_id')->nullable()->constrained('payments')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'payment_date', 'status'], 'idx_payments_branch_date');
            $table->index('candidate_id', 'idx_payments_candidate');
        });

        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('invoice_id')->constrained('invoices')->restrictOnDelete()->cascadeOnUpdate();
            $table->decimal('allocated_amount', 15, 2);
            $table->timestamp('created_at')->useCurrent();

            $table->index('payment_id', 'idx_pay_alloc_payment');
            $table->index('invoice_id', 'idx_pay_alloc_invoice');
        });

        Schema::create('agency_expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_number', 40)->unique('uq_agency_expenses_no');
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('expense_category', 80);
            $table->string('description', 255);
            $table->foreignId('currency_id')->constrained('currencies')->restrictOnDelete()->cascadeOnUpdate();
            $table->decimal('amount', 15, 2);
            $table->date('expense_date');
            $table->enum('payment_method', ['bank_transfer', 'cash', 'card', 'other'])->default('bank_transfer');
            $table->string('reference_number', 120)->nullable();
            $table->foreignId('receipt_file_id')->nullable()->constrained('file_attachments')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('status', ['draft', 'pending_approval', 'approved', 'posted', 'voided'])->default('draft');
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('approved_by')->nullable()->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('approved_at')->nullable();
            $table->string('void_reason', 255)->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'expense_date', 'status'], 'idx_agency_exp_branch_date');
        });

        Schema::create('financial_approvals', function (Blueprint $table) {
            $table->id();
            $table->enum('approvable_type', ['invoice_void', 'payment_refund', 'payment_void', 'expense_approval', 'discount_override']);
            $table->unsignedBigInteger('approvable_id');
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('reason');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('decided_by')->nullable()->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('decided_at')->nullable();
            $table->text('decision_notes')->nullable();
            $table->timestamps();

            $table->index(['approvable_type', 'approvable_id'], 'idx_fin_appr_target');
            $table->index('status', 'idx_fin_appr_status');
        });

        Schema::create('financial_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type', 64);
            $table->unsignedBigInteger('entity_id');
            $table->string('action', 64);
            $table->decimal('amount_before', 15, 2)->nullable();
            $table->decimal('amount_after', 15, 2)->nullable();
            $table->char('currency_code', 3)->nullable();
            $table->string('reason', 255)->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('acted_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['entity_type', 'entity_id', 'created_at'], 'idx_fin_audit_entity');
        });

        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('request_type', ['departure_override', 'blacklist_candidate', 'branch_transfer', 'employer_transfer', 'other']);
            $table->string('approvable_type', 120);
            $table->unsignedBigInteger('approvable_id');
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('reason');
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->index(['approvable_type', 'approvable_id'], 'idx_appr_req_target');
            $table->index(['branch_id', 'status'], 'idx_appr_req_branch_status');
        });

        Schema::create('approval_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approval_request_id')->constrained('approval_requests')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('action', ['submitted', 'approved', 'rejected', 'cancelled']);
            $table->text('notes')->nullable();
            $table->foreignId('acted_by')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['approval_request_id', 'created_at'], 'idx_appr_hist_req');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('category', 64);
            $table->string('title', 160);
            $table->text('body');
            $table->string('action_url', 255)->nullable();
            $table->string('related_type', 120)->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'read_at', 'created_at'], 'idx_notifications_user_read');
        });

        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->nullable()->constrained('notifications')->nullOnDelete()->cascadeOnUpdate();
            $table->enum('channel', ['in_app', 'email', 'whatsapp', 'sms']);
            $table->string('recipient_address', 150);
            $table->string('template_code', 80)->nullable();
            $table->enum('status', ['queued', 'sent', 'failed', 'cancelled'])->default('queued');
            $table->string('provider_name', 64)->nullable();
            $table->string('provider_message_id', 120)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['channel', 'status', 'created_at'], 'idx_notif_logs_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('approval_histories');
        Schema::dropIfExists('approval_requests');
        Schema::dropIfExists('financial_audit_logs');
        Schema::dropIfExists('financial_approvals');
        Schema::dropIfExists('agency_expenses');
        Schema::dropIfExists('payment_allocations');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
    }
};
