<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Employer;
use App\Models\FeeType;
use App\Models\FinancialApproval;
use App\Models\Invoice;
use App\Models\PlacementTrack;
use App\Models\Role;
use App\Models\User;
use App\Services\CandidateRegistrationService;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FinanceMonitoringReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([MasterDataSeeder::class, RbacSeeder::class]);
    }

    private function makeStaff(string $branchCode, string $roleName, string $email): User
    {
        $branch = Branch::where('code', $branchCode)->firstOrFail();
        $role = Role::where('name', $roleName)->firstOrFail();

        $user = User::create([
            'branch_id' => $branch->id,
            'name' => "Staf {$roleName}",
            'email' => $email,
            'password' => Hash::make('Password123'),
            'user_type' => 'staff',
            'is_active' => true,
        ]);
        $user->roles()->attach($role->id, ['branch_id' => $branch->id]);

        return $user;
    }

    public function test_dual_schema_billing_installment_and_manager_audited_void(): void
    {
        $finance = $this->makeStaff('DPS', 'finance_officer', 'fin.dps@example.test');
        $manager = $this->makeStaff('HQ', 'manager', 'mgr.fin@example.test');
        $marketing = $this->makeStaff('DPS', 'marketing', 'mkt.fin@example.test');

        $dps = Branch::where('code', 'DPS')->firstOrFail();
        $idn = Country::where('iso_code_2', 'ID')->firstOrFail();
        $idr = Currency::where('code', 'IDR')->firstOrFail();
        $usd = Currency::where('code', 'USD')->firstOrFail();
        $track = PlacementTrack::where('code', 'cruise_ship')->firstOrFail();
        $candFee = FeeType::where('code', 'MEDICAL_CHECKUP')->firstOrFail();
        $empFee = FeeType::where('code', 'EMPLOYER_PLACEMENT_FEE')->firstOrFail();

        $candUser = app(CandidateRegistrationService::class)->registerFromPortal([
            'full_name' => 'Kandidat Finance Test',
            'email' => 'fin.cand@example.test',
            'phone_primary' => '08123456001',
            'branch_id' => $dps->id,
            'nationality_country_id' => $idn->id,
            'placement_track_id' => $track->id,
            'password' => 'Password123',
        ]);

        $employer = Employer::create([
            'code' => 'EMP-FIN01',
            'name' => 'Grand Cruise Corp',
            'employer_type' => 'cruise_line',
            'country_id' => $idn->id,
            'verification_status' => 'verified',
        ]);

        // Marketing cannot access finance
        $this->actingAs($marketing)->get(route('app.finance.invoices'))->assertForbidden();

        // 1. Finance issues Candidate Invoice (INV-C-DPS-YYYYMM-0001)
        $this->actingAs($finance)
            ->post(route('app.finance.invoices.store'), [
                'bill_to_type' => 'candidate',
                'candidate_id' => $candUser->candidate->id,
                'currency_id' => $idr->id,
                'issue_date' => now()->toDateString(),
                'due_date' => now()->addDays(14)->toDateString(),
                'policy_reference' => 'SK-BIAYA-2026-01',
                'fee_type_id' => $candFee->id,
                'description' => 'Pemeriksaan Medical Maritim',
                'unit_price' => 2000000,
            ])
            ->assertRedirect(route('app.finance.invoices'));

        $candInvoice = Invoice::where('bill_to_type', 'candidate')->firstOrFail();
        $this->assertMatchesRegularExpression('/^INV-C-DPS-\d{6}-0001$/', $candInvoice->invoice_number);

        // 2. Finance issues Employer Invoice (INV-E-DPS-YYYYMM-0001)
        $this->actingAs($finance)
            ->post(route('app.finance.invoices.store'), [
                'bill_to_type' => 'employer',
                'employer_id' => $employer->id,
                'currency_id' => $usd->id,
                'issue_date' => now()->toDateString(),
                'due_date' => now()->addDays(30)->toDateString(),
                'policy_reference' => 'MSA-2026-CL',
                'fee_type_id' => $empFee->id,
                'description' => 'Placement Service Fee',
                'unit_price' => 1500,
            ])
            ->assertRedirect(route('app.finance.invoices'));

        $empInvoice = Invoice::where('bill_to_type', 'employer')->firstOrFail();
        $this->assertMatchesRegularExpression('/^INV-E-DPS-\d{6}-0001$/', $empInvoice->invoice_number);

        // Candidate portal sees ONLY own candidate invoice, never employer invoice
        $this->flushSession();
        $this->actingAs($candUser)
            ->get(route('portal.invoices.index'))
            ->assertOk()
            ->assertSee($candInvoice->invoice_number)
            ->assertDontSee($empInvoice->invoice_number);

        // 3. Installment payment & overpayment guard
        $this->actingAs($finance)
            ->post(route('app.finance.invoices.payments.store', $candInvoice), [
                'amount' => 3000000, // exceeds 2,000,000
                'payment_date' => now()->toDateString(),
                'payment_method' => 'bank_transfer',
            ])
            ->assertSessionHasErrors('amount');

        $this->actingAs($finance)
            ->post(route('app.finance.invoices.payments.store', $candInvoice), [
                'amount' => 1000000,
                'payment_date' => now()->toDateString(),
                'payment_method' => 'bank_transfer',
                'transaction_reference' => 'TRX-001',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('partially_paid', $candInvoice->fresh()->status);
        $this->assertEquals(1000000.00, (float) $candInvoice->fresh()->paid_amount);

        // 4. Immutable Void: Finance requests void -> cannot self-approve -> Manager approves -> marked voided (not deleted)
        $this->actingAs($finance)
            ->post(route('app.finance.invoices.void-request', $empInvoice), [
                'reason' => 'Kesalahan input mata uang tagihan employer.',
            ])
            ->assertRedirect();

        $approval = FinancialApproval::firstOrFail();

        $this->actingAs($finance)
            ->patch(route('app.finance.approvals.decide', $approval), [
                'decision' => 'approved',
                'notes' => 'Self approve',
            ])
            ->assertForbidden();

        $this->actingAs($manager)
            ->patch(route('app.finance.approvals.decide', $approval), [
                'decision' => 'approved',
                'notes' => 'Disetujui untuk diterbitkan ulang.',
            ])
            ->assertRedirect();

        $this->assertSame('voided', $empInvoice->fresh()->status);
        $this->assertDatabaseHas('financial_audit_logs', [
            'entity_type' => 'invoice',
            'entity_id' => $empInvoice->id,
            'action' => 'voided',
        ]);
    }

    public function test_reports_export_respects_permission(): void
    {
        $marketing = $this->makeStaff('DPS', 'marketing', 'mkt.rep@example.test');
        $auditor = $this->makeStaff('HQ', 'auditor', 'aud.rep@example.test');

        // Marketing has reports.view but NOT reports.export
        $this->actingAs($marketing)->get(route('app.reports.index'))->assertOk();
        $this->actingAs($marketing)->get(route('app.reports.candidates.export'))->assertForbidden();

        // Auditor has reports.export
        $this->actingAs($auditor)
            ->get(route('app.reports.candidates.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
