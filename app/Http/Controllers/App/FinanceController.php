<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AgencyExpense;
use App\Models\Candidate;
use App\Models\Currency;
use App\Models\Employer;
use App\Models\FeeType;
use App\Models\FinancialApproval;
use App\Models\Invoice;
use App\Services\InvoicePaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function __construct(private readonly InvoicePaymentService $financeService) {}

    public function invoices(Request $request): View
    {
        $user = $request->user();

        $invoices = Invoice::query()
            ->with(['branch', 'candidate', 'employer', 'currency'])
            ->forUserBranch($user)
            ->when($request->filled('bill_to_type'), fn ($q) => $q->where('bill_to_type', $request->string('bill_to_type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('issue_date')
            ->paginate(15)
            ->withQueryString();

        return view('app.finance.invoices', [
            'invoices' => $invoices,
            'candidates' => Candidate::query()->forUserBranch($user)->orderBy('full_name')->limit(100)->get(),
            'employers' => Employer::query()->where('is_active', true)->orderBy('name')->get(),
            'currencies' => Currency::where('is_active', true)->get(),
            'feeTypes' => FeeType::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function storeInvoice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bill_to_type' => ['required', 'in:candidate,employer,agency_partner'],
            'candidate_id' => ['required_if:bill_to_type,candidate', 'nullable', 'integer', 'exists:candidates,id'],
            'employer_id' => ['required_if:bill_to_type,employer', 'nullable', 'integer', 'exists:employers,id'],
            'currency_id' => ['required', 'integer', 'exists:currencies,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'policy_reference' => ['required', 'string', 'max:150'],
            'fee_type_id' => ['required', 'integer', 'exists:fee_types,id'],
            'description' => ['required', 'string', 'max:255'],
            'unit_price' => ['required', 'numeric', 'min:0.01'],
        ]);

        $invoice = $this->financeService->createInvoice(
            data: $validated,
            items: [[
                'fee_type_id' => $validated['fee_type_id'],
                'description' => $validated['description'],
                'quantity' => 1,
                'unit_price' => $validated['unit_price'],
                'approval_basis' => $validated['policy_reference'],
            ]],
            actor: $request->user(),
        );

        return redirect()->route('app.finance.invoices')
            ->with('status', "Invoice {$invoice->invoice_number} berhasil diterbitkan.");
    }

    public function storePayment(Request $request, Invoice $invoice): RedirectResponse
    {
        if (! $request->user()->hasGlobalAccess() && $invoice->branch_id !== $request->user()->branch_id) {
            abort(403);
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:bank_transfer,cash,virtual_account,card,other'],
            'transaction_reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = $this->financeService->recordInstallmentPayment($invoice, $validated, $request->user());

        return back()->with('status', "Pembayaran {$payment->payment_number} berhasil dicatat dan dialokasikan.");
    }

    public function requestVoid(Request $request, Invoice $invoice): RedirectResponse
    {
        if (! $request->user()->hasGlobalAccess() && $invoice->branch_id !== $request->user()->branch_id) {
            abort(403);
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $this->financeService->requestInvoiceVoid($invoice, $validated['reason'], $request->user());

        return back()->with('status', 'Pengajuan void invoice telah dikirim ke Manager untuk persetujuan.');
    }

    public function approvals(): View
    {
        $approvals = FinancialApproval::query()
            ->with(['requester', 'decider'])
            ->latest('created_at')
            ->paginate(20);

        return view('app.finance.approvals', ['approvals' => $approvals]);
    }

    public function decideApproval(Request $request, FinancialApproval $approval): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'notes' => ['required', 'string', 'max:500'],
        ]);

        $this->financeService->decideFinancialApproval(
            approval: $approval,
            decision: $validated['decision'],
            notes: $validated['notes'],
            manager: $request->user(),
        );

        return back()->with('status', 'Keputusan persetujuan keuangan telah dicatat pada audit log.');
    }

    public function expenses(Request $request): View
    {
        $user = $request->user();
        $expenses = AgencyExpense::query()
            ->with(['branch', 'currency'])
            ->when(! $user->hasGlobalAccess(), fn ($q) => $q->where('branch_id', $user->branch_id))
            ->latest('expense_date')
            ->paginate(15);

        return view('app.finance.expenses', [
            'expenses' => $expenses,
            'currencies' => Currency::where('is_active', true)->get(),
        ]);
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'expense_category' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:255'],
            'currency_id' => ['required', 'integer', 'exists:currencies,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:bank_transfer,cash,card,other'],
            'reference_number' => ['nullable', 'string', 'max:120'],
        ]);

        $expense = $this->financeService->recordAgencyExpense($validated, $request->user());

        return back()->with('status', "Pengeluaran operasional {$expense->expense_number} berhasil dicatat.");
    }
}
