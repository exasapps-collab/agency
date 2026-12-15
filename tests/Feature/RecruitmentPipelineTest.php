<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\CandidateApplication;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Department;
use App\Models\Employer;
use App\Models\JobOrder;
use App\Models\JobPosition;
use App\Models\PlacementTrack;
use App\Models\Role;
use App\Models\User;
use App\Services\CandidateRegistrationService;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RecruitmentPipelineTest extends TestCase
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

    public function test_employer_verification_job_order_and_full_selection_pipeline(): void
    {
        $recruiter = $this->makeStaff('DPS', 'recruitment_officer', 'rec.dps@example.test');
        $manager = $this->makeStaff('HQ', 'manager', 'mgr.hq@example.test');
        $usa = Country::where('iso_code_2', 'US')->firstOrFail();
        $idn = Country::where('iso_code_2', 'ID')->firstOrFail();
        $usd = Currency::where('code', 'USD')->firstOrFail();
        $cruiseTrack = PlacementTrack::where('code', 'cruise_ship')->firstOrFail();
        $dept = Department::where('code', 'CS-FB')->firstOrFail();
        $pos = JobPosition::where('code', 'CS-WAITER')->firstOrFail();
        $dps = Branch::where('code', 'DPS')->firstOrFail();

        // 1. Recruiter creates employer -> starts unverified; recruiter cannot self-verify
        $this->actingAs($recruiter)
            ->post(route('app.employers.store'), [
                'code' => 'CL-OCEAN',
                'name' => 'Oceanic Cruise Line',
                'employer_type' => 'cruise_line',
                'country_id' => $usa->id,
                'source_info' => 'Direct Manning Agreement',
            ])
            ->assertRedirect(route('app.employers.index'));

        $employer = Employer::where('code', 'CL-OCEAN')->firstOrFail();
        $this->assertSame('unverified', $employer->verification_status);

        $this->actingAs($recruiter)
            ->patch(route('app.employers.verify', $employer), ['verification_status' => 'verified'])
            ->assertForbidden();

        // Manager verifies employer
        $this->actingAs($manager)
            ->patch(route('app.employers.verify', $employer), ['verification_status' => 'verified'])
            ->assertRedirect();

        $this->assertSame('verified', $employer->fresh()->verification_status);

        // 2. Recruiter creates Job Order -> generates atomic JO-CS-YYYY-0001
        $this->actingAs($recruiter)
            ->post(route('app.job-orders.store'), [
                'placement_track_id' => $cruiseTrack->id,
                'employer_id' => $employer->id,
                'country_id' => $usa->id,
                'department_id' => $dept->id,
                'job_position_id' => $pos->id,
                'title' => 'Assistant Waiter — Cruise 2026',
                'quota_needed' => 10,
                'salary_min' => 1200,
                'salary_max' => 1500,
                'currency_id' => $usd->id,
                'contract_duration_months' => 8,
                'status' => 'open',
            ])
            ->assertRedirect();

        $jobOrder = JobOrder::firstOrFail();
        $this->assertMatchesRegularExpression('/^JO-CS-\d{4}-0001$/', $jobOrder->code);

        // 3. Candidate self-registers and applies via Portal
        $candUser = app(CandidateRegistrationService::class)->registerFromPortal([
            'full_name' => 'Kandidat Cruise Test',
            'email' => 'cruise.cand@example.test',
            'phone_primary' => '08123400001',
            'branch_id' => $dps->id,
            'nationality_country_id' => $idn->id,
            'placement_track_id' => $cruiseTrack->id,
            'password' => 'Password123',
        ]);

        $this->actingAs($candUser)
            ->post(route('portal.applications.store'), ['job_order_id' => $jobOrder->id])
            ->assertRedirect(route('portal.applications.index'));

        $application = CandidateApplication::where('candidate_id', $candUser->candidate->id)->firstOrFail();
        $this->assertSame('applied', $application->status);
        $this->assertSame('in_recruitment', $candUser->candidate->fresh()->status->code);

        // Duplicate application to same job order is blocked
        $this->actingAs($candUser)
            ->post(route('portal.applications.store'), ['job_order_id' => $jobOrder->id])
            ->assertSessionHasErrors('job_order_id');

        // 4. Recruiter schedules interview, records assessment, and records final decision = passed
        $this->actingAs($recruiter)
            ->post(route('app.applications.interviews.store', $application), [
                'interview_type' => 'employer',
                'scheduled_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
                'interviewer_name' => 'HR Cruise Partner',
                'location_or_link' => 'Zoom Meeting',
            ])
            ->assertRedirect();

        $this->assertSame('interview_scheduled', $application->fresh()->status);

        $this->actingAs($recruiter)
            ->post(route('app.applications.assessments.store', $application), [
                'assessment_type' => 'language',
                'score' => 88,
                'max_score' => 100,
                'result' => 'pass',
                'evaluator_name' => 'English Assessor',
            ])
            ->assertRedirect();

        $this->assertSame('assessed', $application->fresh()->status);

        $this->actingAs($recruiter)
            ->post(route('app.applications.decisions.store', $application), [
                'decision' => 'passed',
                'reason' => 'Memenuhi standar bahasa Inggris dan pengalaman F&B.',
            ])
            ->assertRedirect();

        $this->assertSame('offered', $application->fresh()->status);
        $this->assertSame('selected', $candUser->candidate->fresh()->status->code);
        $this->assertDatabaseCount('candidate_stage_histories', 4);
    }
}
