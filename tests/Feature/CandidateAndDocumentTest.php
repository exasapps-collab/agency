<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\Country;
use App\Models\DocumentType;
use App\Models\PlacementTrack;
use App\Models\Role;
use App\Models\User;
use App\Services\CandidateRegistrationService;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CandidateAndDocumentTest extends TestCase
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
            'name' => "Staf {$roleName} {$branchCode}",
            'email' => $email,
            'password' => Hash::make('Password123'),
            'user_type' => 'staff',
            'is_active' => true,
        ]);
        $user->roles()->attach($role->id, ['branch_id' => $branch->id]);

        return $user;
    }

    private function registerPortalCandidate(string $branchCode, string $email, string $trackCode = 'cruise_ship'): User
    {
        $branch = Branch::where('code', $branchCode)->firstOrFail();
        $country = Country::where('iso_code_2', 'ID')->firstOrFail();
        $track = PlacementTrack::where('code', $trackCode)->firstOrFail();

        return app(CandidateRegistrationService::class)->registerFromPortal([
            'full_name' => 'Kandidat '.$email,
            'email' => $email,
            'phone_primary' => '081234567890',
            'branch_id' => $branch->id,
            'nationality_country_id' => $country->id,
            'placement_track_id' => $track->id,
            'password' => 'Password123',
        ], '127.0.0.1');
    }

    public function test_branch_scoping_prevents_cross_branch_candidate_access(): void
    {
        $dpsMarketing = $this->makeStaff('DPS', 'marketing', 'mkt.dps@example.test');
        $jktCandidateUser = $this->registerPortalCandidate('JKT', 'cand.jkt@example.test');
        $jktCandidate = $jktCandidateUser->candidate;

        $this->actingAs($dpsMarketing);

        // DPS staff cannot view JKT candidate detail
        $this->get(route('app.candidates.show', $jktCandidate))->assertForbidden();

        // DPS staff CAN register a candidate in DPS
        $country = Country::where('iso_code_2', 'ID')->firstOrFail();
        $track = PlacementTrack::where('code', 'hospitality')->firstOrFail();

        $response = $this->post(route('app.candidates.store'), [
            'full_name' => 'Kandidat Cabang DPS',
            'nationality_country_id' => $country->id,
            'national_id' => '5101010101019999',
            'phone_primary' => '081999888777',
            'placement_track_id' => $track->id,
            'privacy_consent' => '1',
        ]);

        $dpsCandidate = Candidate::where('full_name', 'Kandidat Cabang DPS')->firstOrFail();
        $response->assertRedirect(route('app.candidates.show', $dpsCandidate));
        $this->assertSame('************9999', $dpsCandidate->national_id_masked);
        $this->get(route('app.candidates.show', $dpsCandidate))->assertOk();
    }

    public function test_private_document_upload_masking_verification_versioning_and_anti_idor(): void
    {
        $candAUser = $this->registerPortalCandidate('DPS', 'canda@example.test', 'cruise_ship');
        $candBUser = $this->registerPortalCandidate('DPS', 'candb@example.test', 'cruise_ship');
        $docOfficer = $this->makeStaff('DPS', 'document_officer', 'doc.dps@example.test');
        $marketing = $this->makeStaff('DPS', 'marketing', 'mkt2.dps@example.test');
        $passportType = DocumentType::where('code', 'PASSPORT')->firstOrFail();

        // 1. Candidate A uploads disallowed file (.php) -> rejected
        $this->actingAs($candAUser)
            ->post(route('portal.documents.store'), [
                'document_type_id' => $passportType->id,
                'document_number' => 'X12349876',
                'file' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors('file');

        // 2. Candidate A uploads valid PDF passport -> stored on private disk & masked
        $pdfFile = UploadedFile::fake()->create('passport-v1.pdf', 120, 'application/pdf');
        $this->actingAs($candAUser)
            ->post(route('portal.documents.store'), [
                'document_type_id' => $passportType->id,
                'document_number' => 'X12349876',
                'issuing_authority' => 'Imigrasi Denpasar',
                'issued_date' => now()->subYear()->toDateString(),
                'expiry_date' => now()->addYears(4)->toDateString(),
                'file' => $pdfFile,
            ])
            ->assertRedirect(route('portal.documents.index'));

        $doc = CandidateDocument::with('currentFile')->where('candidate_id', $candAUser->candidate->id)->firstOrFail();
        $this->assertSame(1, $doc->version_number);
        $this->assertSame('pending_review', $doc->verification_status);
        $this->assertSame('*****9876', $doc->document_number_masked);
        Storage::disk('private')->assertExists($doc->currentFile->storage_path);

        // 3. Anti-IDOR: Candidate B cannot download Candidate A's document
        $this->actingAs($candBUser)
            ->get(route('files.download', $doc->currentFile->uuid))
            ->assertForbidden();

        // Candidate A CAN download own document
        $this->actingAs($candAUser)
            ->get(route('files.download', $doc->currentFile->uuid))
            ->assertOk();

        // 4. Document Officer requests revision -> Candidate A re-uploads v2 -> Document Officer verifies
        $this->actingAs($docOfficer)
            ->patch(route('app.documents.review', $doc), [
                'decision' => 'revision_required',
                'notes' => 'Halaman bio paspor kurang jelas, mohon unggah ulang.',
            ])
            ->assertRedirect();

        $doc->refresh();
        $this->assertSame('revision_required', $doc->verification_status);

        $pdfFileV2 = UploadedFile::fake()->create('passport-v2.pdf', 140, 'application/pdf');
        $this->actingAs($candAUser)
            ->post(route('portal.documents.store'), [
                'document_type_id' => $passportType->id,
                'file' => $pdfFileV2,
            ])
            ->assertRedirect(route('portal.documents.index'));

        $doc->refresh();
        $this->assertSame(2, $doc->version_number);
        $this->assertSame('pending_review', $doc->verification_status);

        $this->actingAs($docOfficer)
            ->patch(route('app.documents.review', $doc), [
                'decision' => 'verified',
                'notes' => 'Dokumen jelas dan sesuai.',
            ])
            ->assertRedirect();

        $doc->refresh();
        $this->assertSame('verified', $doc->verification_status);
        $this->assertDatabaseCount('document_verification_histories', 4);

        // 5. Reveal unmasked number: Document Officer allowed & audited; Marketing forbidden
        $this->actingAs($marketing)
            ->get(route('app.documents.reveal', $doc))
            ->assertForbidden();

        $this->actingAs($docOfficer)
            ->get(route('app.documents.reveal', $doc))
            ->assertOk()
            ->assertJson(['number' => 'X12349876']);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $docOfficer->id,
            'event' => 'security.unmasked_value_viewed',
        ]);
    }

    public function test_expiring_documents_command_marks_past_expiry_as_expired(): void
    {
        $candUser = $this->registerPortalCandidate('DPS', 'expired.doc@example.test');
        $docOfficer = $this->makeStaff('DPS', 'document_officer', 'doc2.dps@example.test');
        $medType = DocumentType::where('code', 'MEDICAL_MARITIME')->firstOrFail();

        $this->actingAs($candUser)
            ->post(route('portal.documents.store'), [
                'document_type_id' => $medType->id,
                'issued_date' => now()->subYear()->toDateString(),
                'expiry_date' => now()->subDay()->toDateString(),
                'file' => UploadedFile::fake()->create('medical.pdf', 100, 'application/pdf'),
            ]);

        $doc = CandidateDocument::where('candidate_id', $candUser->candidate->id)->firstOrFail();

        $this->actingAs($docOfficer)
            ->patch(route('app.documents.review', $doc), [
                'decision' => 'verified',
                'notes' => 'Valid saat pemeriksaan awal.',
            ]);

        $this->artisan('omna:check-expiring-documents')->assertSuccessful();

        $doc->refresh();
        $this->assertSame('expired', $doc->verification_status);
        $this->assertDatabaseHas('activity_logs', [
            'event' => 'document.auto_expired',
            'auditable_id' => $doc->id,
        ]);
    }
}
