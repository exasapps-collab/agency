<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Candidate;
use App\Models\Country;
use App\Models\PlacementTrack;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FoundationAuthRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([MasterDataSeeder::class, RbacSeeder::class]);
    }

    public function test_candidate_can_self_register_with_privacy_consent_and_get_unique_reg_number(): void
    {
        $branch = Branch::where('code', 'DPS')->firstOrFail();
        $country = Country::where('iso_code_2', 'ID')->firstOrFail();
        $track = PlacementTrack::where('code', 'cruise_ship')->firstOrFail();

        $response = $this->post(route('portal.register.store'), [
            'full_name' => 'Kandidat Uji Pertama',
            'email' => 'kandidat1@example.test',
            'phone_primary' => '081200000001',
            'branch_id' => $branch->id,
            'nationality_country_id' => $country->id,
            'placement_track_id' => $track->id,
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'privacy_consent' => '1',
        ]);

        $response->assertRedirect(route('portal.dashboard'));

        $candidate = Candidate::where('email', 'kandidat1@example.test')->firstOrFail();
        $this->assertMatchesRegularExpression('/^REG-DPS-\d{4}-00001$/', $candidate->registration_number);
        $this->assertDatabaseHas('candidate_consents', [
            'candidate_id' => $candidate->id,
            'privacy_policy_version' => 'v1.0-2026',
            'consent_method' => 'portal_digital',
        ]);
        $this->assertDatabaseHas('candidate_status_histories', [
            'candidate_id' => $candidate->id,
        ]);

        // Candidate cannot access staff back-office
        $this->get(route('app.dashboard'))->assertForbidden();
        $this->get(route('portal.dashboard'))->assertOk()->assertSee($candidate->registration_number);
    }

    public function test_candidate_registration_fails_without_privacy_consent(): void
    {
        $branch = Branch::where('code', 'DPS')->firstOrFail();
        $country = Country::where('iso_code_2', 'ID')->firstOrFail();
        $track = PlacementTrack::where('code', 'hospitality')->firstOrFail();

        $response = $this->post(route('portal.register.store'), [
            'full_name' => 'Tanpa Consent',
            'email' => 'noconsent@example.test',
            'phone_primary' => '081200000002',
            'branch_id' => $branch->id,
            'nationality_country_id' => $country->id,
            'placement_track_id' => $track->id,
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertSessionHasErrors('privacy_consent');
        $this->assertDatabaseMissing('users', ['email' => 'noconsent@example.test']);
    }

    public function test_staff_rbac_and_portal_isolation_are_enforced(): void
    {
        $dps = Branch::where('code', 'DPS')->firstOrFail();
        $marketingRole = Role::where('name', 'marketing')->firstOrFail();

        $staff = User::create([
            'branch_id' => $dps->id,
            'name' => 'Staf Marketing DPS',
            'email' => 'marketing.dps@example.test',
            'password' => Hash::make('Password123'),
            'user_type' => 'staff',
            'is_active' => true,
        ]);
        $staff->roles()->attach($marketingRole->id, ['branch_id' => $dps->id]);

        $this->post(route('login.attempt'), [
            'email' => 'marketing.dps@example.test',
            'password' => 'Password123',
        ])->assertRedirect(route('app.dashboard'));

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $staff->id,
            'event' => 'auth.staff_login',
        ]);

        // Allowed on dashboard (without finance summary)
        $this->get(route('app.dashboard'))
            ->assertOk()
            ->assertDontSee('Ringkasan Keuangan');

        // Forbidden on admin routes and candidate portal
        $this->get(route('app.admin.users.index'))->assertForbidden();
        $this->get(route('app.admin.roles.index'))->assertForbidden();
        $this->get(route('app.admin.audit-logs.index'))->assertForbidden();
        $this->get(route('portal.dashboard'))->assertForbidden();
    }

    public function test_super_admin_can_manage_users_branches_and_view_audit_logs(): void
    {
        $hq = Branch::where('code', 'HQ')->firstOrFail();
        $superAdminRole = Role::where('name', 'super_admin')->firstOrFail();

        $admin = User::create([
            'branch_id' => $hq->id,
            'name' => 'Super Admin',
            'email' => 'superadmin@example.test',
            'password' => Hash::make('Password123'),
            'user_type' => 'staff',
            'is_active' => true,
        ]);
        $admin->roles()->attach($superAdminRole->id, ['branch_id' => $hq->id]);

        $this->actingAs($admin);

        $this->get(route('app.dashboard'))->assertOk()->assertSee('Ringkasan Keuangan');
        $this->get(route('app.admin.users.index'))->assertOk();
        $this->get(route('app.admin.branches.index'))->assertOk();
        $this->get(route('app.admin.roles.index'))->assertOk();
        $this->get(route('app.admin.audit-logs.index'))->assertOk();
    }
}
