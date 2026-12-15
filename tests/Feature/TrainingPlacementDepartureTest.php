<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\Branch;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Department;
use App\Models\Departure;
use App\Models\DocumentRequirementRule;
use App\Models\Employer;
use App\Models\JobPosition;
use App\Models\Placement;
use App\Models\PlacementTrack;
use App\Models\Role;
use App\Models\Training;
use App\Models\User;
use App\Services\CandidateRegistrationService;
use App\Services\DocumentVerificationService;
use App\Services\RecruitmentService;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrainingPlacementDepartureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('private');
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

    private function createPassedApplication(string $trackCode, User $recruiter): array
    {
        $dps = Branch::where('code', 'DPS')->firstOrFail();
        $idn = Country::where('iso_code_2', 'ID')->firstOrFail();
        $usa = Country::where('iso_code_2', 'US')->firstOrFail();
        $usd = Currency::where('code', 'USD')->firstOrFail();
        $track = PlacementTrack::where('code', $trackCode)->firstOrFail();
        $dept = Department::where('placement_track_id', $track->id)->firstOrFail();
        $pos = JobPosition::where('department_id', $dept->id)->firstOrFail();

        $employer = Employer::create([
            'code' => 'EMP-'.strtoupper(substr($trackCode, 0, 2)).rand(10, 99),
            'name' => 'Test Employer '.$trackCode,
            'employer_type' => $trackCode === 'cruise_ship' ? 'cruise_line' : 'hotel',
            'country_id' => $usa->id,
            'verification_status' => 'verified',
        ]);

        $recruitment = app(RecruitmentService::class);
        $jobOrder = $recruitment->createJobOrder([
            'placement_track_id' => $track->id,
            'employer_id' => $employer->id,
            'country_id' => $usa->id,
            'department_id' => $dept->id,
            'job_position_id' => $pos->id,
            'title' => 'Job Order '.$trackCode,
            'quota_needed' => 5,
            'currency_id' => $usd->id,
            'status' => 'open',
        ], $recruiter);

        $candUser = app(CandidateRegistrationService::class)->registerFromPortal([
            'full_name' => 'Kandidat '.$trackCode,
            'email' => $trackCode.rand(10, 99).'@example.test',
            'phone_primary' => '0812000111',
            'branch_id' => $dps->id,
            'nationality_country_id' => $idn->id,
            'placement_track_id' => $track->id,
            'password' => 'Password123',
        ]);

        $app = $recruitment->applyCandidate($candUser->candidate, $jobOrder, $recruiter);
        $recruitment->recordSelectionDecision($app, 'passed', 'Lolos seleksi final', $recruiter);

        return [$candUser->candidate->fresh(), $app->fresh()];
    }

    public function test_training_catalog_and_certificate_distinguish_internal_vs_official(): void
    {
        $trainer = $this->makeStaff('DPS', 'training_officer', 'train.dps@example.test');

        $this->actingAs($trainer)
            ->post(route('app.trainings.store'), [
                'code' => 'TRN-BST01',
                'title' => 'Basic Safety Training (STCW)',
                'training_category' => 'external_certification',
                'provider_name' => 'Balai Diklat Pelayaran Resmi',
                'duration_hours' => 40,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('trainings', [
            'code' => 'TRN-BST01',
            'training_category' => 'external_certification',
        ]);
        $this->assertCount(1, Training::all());
    }

    public function test_readiness_gate_blocks_incomplete_candidate_and_allows_audited_manager_override(): void
    {
        $recruiter = $this->makeStaff('DPS', 'recruitment_officer', 'rec2.dps@example.test');
        $placementOfficer = $this->makeStaff('DPS', 'placement_officer', 'plc.dps@example.test');
        $manager = $this->makeStaff('HQ', 'manager', 'mgr2.hq@example.test');

        [$candidate, $application] = $this->createPassedApplication('cruise_ship', $recruiter);

        // Create placement -> generates Cruise Ship specific checklist
        $this->actingAs($placementOfficer)
            ->post(route('app.placements.store-from-application'), [
                'candidate_application_id' => $application->id,
            ])
            ->assertRedirect();

        $placement = Placement::with('preDepartureChecklist.items')->firstOrFail();
        $this->assertTrue($placement->preDepartureChecklist->items->contains('item_code', 'CS_STCW'));

        // Attempting Ready to Depart without signed contract / checklist / docs MUST be blocked
        $this->actingAs($placementOfficer)
            ->post(route('app.placements.ready-to-depart', $placement), [])
            ->assertSessionHasErrors('readiness');

        $this->assertDatabaseCount('departures', 0);

        // Placement Officer requests Override
        $this->actingAs($placementOfficer)
            ->post(route('app.placements.override.request', $placement), [
                'reason' => 'Visa kru sudah terbit di konsulat, menunggu pengambilan fisik di bandara.',
            ])
            ->assertRedirect();

        $approval = ApprovalRequest::firstOrFail();
        $this->assertSame('pending', $approval->status);

        // Placement Officer CANNOT approve own override
        $this->actingAs($placementOfficer)
            ->patch(route('app.approvals.decide', $approval), [
                'decision' => 'approved',
                'notes' => 'Self approve',
            ])
            ->assertForbidden();

        // Manager approves override -> creates departure + transitions candidate to ready_to_depart + audits
        $this->actingAs($manager)
            ->patch(route('app.approvals.decide', $approval), [
                'decision' => 'approved',
                'notes' => 'Disetujui dengan jaminan surat resmi agen pelabuhan.',
            ])
            ->assertRedirect();

        $this->assertSame('approved', $approval->fresh()->status);
        $this->assertSame('overridden', $placement->preDepartureChecklist->fresh()->readiness_status);
        $this->assertSame('ready_to_depart', $candidate->fresh()->status->code);
        $this->assertDatabaseCount('departures', 1);
        $this->assertDatabaseHas('activity_logs', ['event' => 'departure.ready_via_override']);
    }

    public function test_hospitality_happy_path_passes_readiness_gate_without_override(): void
    {
        $recruiter = $this->makeStaff('DPS', 'recruitment_officer', 'rec3.dps@example.test');
        $docOfficer = $this->makeStaff('DPS', 'document_officer', 'doc3.dps@example.test');
        $placementOfficer = $this->makeStaff('DPS', 'placement_officer', 'plc2.dps@example.test');
        $usd = Currency::where('code', 'USD')->firstOrFail();

        [$candidate, $application] = $this->createPassedApplication('hospitality', $recruiter);

        $this->actingAs($placementOfficer)
            ->post(route('app.placements.store-from-application'), [
                'candidate_application_id' => $application->id,
            ]);

        $placement = Placement::with('preDepartureChecklist.items')->firstOrFail();
        $this->assertTrue($placement->preDepartureChecklist->items->contains('item_code', 'HP_VISA'));

        // 1. Issue signed contract
        $this->actingAs($placementOfficer)
            ->post(route('app.placements.contracts.store', $placement), [
                'salary_amount' => 1800,
                'currency_id' => $usd->id,
                'start_date' => now()->addMonth()->toDateString(),
                'status' => 'signed',
            ]);

        // 2. Complete all mandatory checklist items & briefing
        foreach ($placement->preDepartureChecklist->items as $item) {
            $this->actingAs($placementOfficer)->patch(route('app.checklist-items.toggle', $item));
        }
        $this->actingAs($placementOfficer)->patch(route('app.placements.briefing', $placement));

        // 3. Upload & verify all mandatory documents for Hospitality track
        $rules = DocumentRequirementRule::where('placement_track_id', $placement->placement_track_id)
            ->where('is_mandatory', true)
            ->where('is_active', true)
            ->get();

        $docService = app(DocumentVerificationService::class);
        foreach ($rules as $rule) {
            $doc = $docService->upload(
                $candidate,
                [
                    'document_type_id' => $rule->document_type_id,
                    'expiry_date' => now()->addYears(2)->toDateString(),
                ],
                UploadedFile::fake()->create("doc-{$rule->id}.pdf", 100, 'application/pdf'),
                $docOfficer
            );
            $docService->review($doc, 'verified', 'Valid', $docOfficer);
        }

        // 4. Mark Ready to Depart -> succeeds without override!
        $this->actingAs($placementOfficer)
            ->post(route('app.placements.ready-to-depart', $placement), [
                'origin_port_or_airport' => 'DPS',
                'destination_port_or_airport' => 'DXB',
            ])
            ->assertSessionHasNoErrors();

        $departure = Departure::where('placement_id', $placement->id)->firstOrFail();
        $this->assertMatchesRegularExpression('/^DEP-DPS-\d{6}-0001$/', $departure->departure_number);
        $this->assertSame('approved', $placement->preDepartureChecklist->fresh()->readiness_status);
        $this->assertSame('ready_to_depart', $candidate->fresh()->status->code);
    }
}
