<?php

namespace App\Services;

use App\Models\AgencyExpense;
use App\Models\Branch;
use App\Models\Currency;
use App\Models\FinancialApproval;
use App\Models\FinancialAuditLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvoicePaymentService
{
    public function __construct(private readonly SequenceNumberService $sequenceService) {}

    public function createInvoice(array $data, array $items, User $actor): Invoice
    {
        return DB::transaction(function () use ($data, $items, $actor): Invoice {
            $branchId = $actor->hasGlobalAccess() && ! empty($data['branch_id'])
                ? (int) $data['branch_id']
                : (int) $actor->branch_id;

            $branch = Branch::findOrFail($branchId);
            $currency = Currency::findOrFail($data['currency_id']);
            $invoiceNumber = $this->sequenceService->nextInvoiceNumber($data['bill_to_type'], $branch->code);

            $subtotal = 0.0;
            foreach ($items as $item) {
                $subtotal += ((float) $item['quantity']) * ((float) $item['unit_price']);
            }
            $discount = (float) ($data['discount_amount'] ?? 0);
            $total = max(0.0, round($subtotal - $discount, 2));

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'branch_id' => $branch->id,
                'bill_to_type' => $data['bill_to_type'],
                'candidate_id' => $data['candidate_id'] ?? null,
                'employer_id' => $data['employer_id'] ?? null,
                'agency_partner_id' => $data['agency_partner_id'] ?? null,
                'placement_id' => $data['placement_id'] ?? null,
                'currency_id' => $currency->id,
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'subtotal_amount' => round($subtotal, 2),
                'discount_amount' => round($discount, 2),
                'total_amount' => $total,
                'paid_amount' => 0.00,
                'status' => 'issued',
                'policy_reference' => $data['policy_reference'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            foreach ($items as $item) {
                $qty = (float) $item['quantity'];
                $price = (float) $item['unit_price'];
                $invoice->items()->create([
                    'fee_type_id' => $item['fee_type_id'],
                    'description' => $item['description'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'line_total' => round($qty * $price, 2),
                    'approval_basis' => $item['approval_basis'] ?? $data['policy_reference'] ?? null,
                    'created_at' => now(),
                ]);
            }

            $this->logFinancialAudit(
                entityType: 'invoice',
                entityId: $invoice->id,
                action: 'issued',
                amountBefore: 0.00,
                amountAfter: $total,
                currencyCode: $currency->code,
                reason: "Penerbitan invoice {$invoiceNumber} ({$data['bill_to_type']})",
                actor: $actor,
            );

            return $invoice;
        });
    }

    public function recordInstallmentPayment(Invoice $invoice, array $data, User $actor): Payment
    {
        return DB::transaction(function () use ($invoice, $data, $actor): Payment {
            $lockedInvoice = Invoice::query()
                ->with(['branch', 'currency'])
                ->whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($lockedInvoice->status, ['voided', 'paid', 'draft'], true)) {
                throw ValidationException::withMessages([
                    'amount' => 'Invoice ini tidak dapat menerima pembayaran (status: '.$lockedInvoice->status.').',
                ]);
            }

            $amount = round((float) $data['amount'], 2);
            $remaining = $lockedInvoice->remainingAmount();

            if ($amount <= 0 || $amount > $remaining + 0.001) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pembayaran melebihi sisa tagihan ('.number_format($remaining, 2).').',
                ]);
            }

            $paymentNumber = $this->sequenceService->nextPaymentNumber($lockedInvoice->branch->code);

            $payment = Payment::create([
                'payment_number' => $paymentNumber,
                'branch_id' => $lockedInvoice->branch_id,
                'payer_type' => $lockedInvoice->bill_to_type,
                'candidate_id' => $lockedInvoice->candidate_id,
                'employer_id' => $lockedInvoice->employer_id,
                'agency_partner_id' => $lockedInvoice->agency_partner_id,
                'currency_id' => $lockedInvoice->currency_id,
                'amount' => $amount,
                'payment_date' => $data['payment_date'],
                'payment_method' => $data['payment_method'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'status' => 'posted',
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $actor->id,
                'verified_by' => $actor->id,
                'verified_at' => now(),
            ]);

            PaymentAllocation::create([
                'payment_id' => $payment->id,
                'invoice_id' => $lockedInvoice->id,
                'allocated_amount' => $amount,
                'created_at' => now(),
            ]);

            $oldPaid = (float) $lockedInvoice->paid_amount;
            $newPaid = round($oldPaid + $amount, 2);
            $newStatus = $newPaid >= (float) $lockedInvoice->total_amount ? 'paid' : 'partially_paid';

            $lockedInvoice->update([
                'paid_amount' => $newPaid,
                'status' => $newStatus,
            ]);

            $this->logFinancialAudit(
                entityType: 'invoice',
                entityId: $lockedInvoice->id,
                action: 'payment_allocated',
                amountBefore: $oldPaid,
                amountAfter: $newPaid,
                currencyCode: $lockedInvoice->currency->code,
                reason: "Pembayaran {$paymentNumber} dialokasikan",
                actor: $actor,
                metadata: ['payment_id' => $payment->id, 'method' => $payment->payment_method],
            );

            return $payment;
        });
    }

    public function requestInvoiceVoid(Invoice $invoice, string $reason, User $actor): FinancialApproval
    {
        if ($invoice->status === 'voided') {
            throw ValidationException::withMessages(['invoice' => 'Invoice sudah berstatus void.']);
        }

        return FinancialApproval::create([
            'approvable_type' => 'invoice_void',
            'approvable_id' => $invoice->id,
            'requested_by' => $actor->id,
            'reason' => $reason,
            'status' => 'pending',
        ]);
    }

    public function decideFinancialApproval(FinancialApproval $approval, string $decision, string $notes, User $manager): FinancialApproval
    {
        if ($approval->status !== 'pending') {
            throw ValidationException::withMessages(['approval' => 'Pengajuan keuangan ini sudah diproses.']);
        }

        return DB::transaction(function () use ($approval, $decision, $notes, $manager): FinancialApproval {
            $approval->update([
                'status' => $decision,
                'decided_by' => $manager->id,
                'decided_at' => now(),
                'decision_notes' => $notes,
            ]);

            if ($decision === 'approved' && $approval->approvable_type === 'invoice_void') {
                $invoice = Invoice::with('currency')->lockForUpdate()->findOrFail($approval->approvable_id);
                $oldTotal = (float) $invoice->total_amount;

                // Never hard-delete posted financial transactions; mark voided with full audit trail
                $invoice->update([
                    'status' => 'voided',
                    'void_reason' => $approval->reason.' | Manager: '.$notes,
                    'voided_by' => $manager->id,
                    'voided_at' => now(),
                ]);

                $this->logFinancialAudit(
                    entityType: 'invoice',
                    entityId: $invoice->id,
                    action: 'voided',
                    amountBefore: $oldTotal,
                    amountAfter: 0.00,
                    currencyCode: $invoice->currency->code,
                    reason: $approval->reason,
                    actor: $manager,
                    metadata: ['approval_id' => $approval->id, 'manager_notes' => $notes],
                );
            }

            return $approval->refresh();
        });
    }

    public function recordAgencyExpense(array $data, User $actor): AgencyExpense
    {
        return DB::transaction(function () use ($data, $actor): AgencyExpense {
            $branchId = $actor->hasGlobalAccess() && ! empty($data['branch_id'])
                ? (int) $data['branch_id']
                : (int) $actor->branch_id;
            $branch = Branch::findOrFail($branchId);
            $currency = Currency::findOrFail($data['currency_id']);
            $expNumber = $this->sequenceService->next(
                'EXP:'.$branch->code.':'.now()->format('Ym'),
                'EXP-'.$branch->code.'-'.now()->format('Ym').'-',
                4
            );

            $expense = AgencyExpense::create([
                'expense_number' => $expNumber,
                'branch_id' => $branch->id,
                'expense_category' => $data['expense_category'],
                'description' => $data['description'],
                'currency_id' => $currency->id,
                'amount' => round((float) $data['amount'], 2),
                'expense_date' => $data['expense_date'],
                'payment_method' => $data['payment_method'],
                'reference_number' => $data['reference_number'] ?? null,
                'status' => 'posted',
                'recorded_by' => $actor->id,
            ]);

            $this->logFinancialAudit(
                entityType: 'agency_expense',
                entityId: $expense->id,
                action: 'posted',
                amountBefore: 0.00,
                amountAfter: (float) $expense->amount,
                currencyCode: $currency->code,
                reason: $expense->description,
                actor: $actor,
            );

            return $expense;
        });
    }

    private function logFinancialAudit(
        string $entityType,
        int $entityId,
        string $action,
        ?float $amountBefore,
        ?float $amountAfter,
        ?string $currencyCode,
        string $reason,
        User $actor,
        ?array $metadata = null,
    ): void {
        FinancialAuditLog::create([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action' => $action,
            'amount_before' => $amountBefore,
            'amount_after' => $amountAfter,
            'currency_code' => $currencyCode,
            'reason' => $reason,
            'metadata' => $metadata,
            'acted_by' => $actor->id,
            'ip_address' => request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
