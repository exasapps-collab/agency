<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $candidate = $request->user()->candidate()->firstOrFail();

        // Anti-IDOR & Privacy: Candidate strictly sees only their own candidate-billed invoices
        $invoices = Invoice::query()
            ->with(['currency', 'items.feeType', 'allocations.payment'])
            ->where('bill_to_type', 'candidate')
            ->where('candidate_id', $candidate->id)
            ->where('status', '!=', 'draft')
            ->latest('issue_date')
            ->get();

        return view('portal.invoices', [
            'candidate' => $candidate,
            'invoices' => $invoices,
        ]);
    }
}
