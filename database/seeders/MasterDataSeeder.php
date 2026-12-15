<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Branches
        $branches = [
            [
                'code' => 'HQ',
                'name' => 'Kantor Pusat',
                'city' => 'Denpasar',
                'address' => 'Jl. Bypass Ngurah Rai No. 100, Sanur, Denpasar, Bali',
                'phone' => '+62 361 0000 100',
                'email' => 'hq@omna-agency.example',
                'is_headquarters' => true,
                'is_active' => true,
            ],
            [
                'code' => 'DPS',
                'name' => 'Cabang Denpasar',
                'city' => 'Denpasar',
                'address' => 'Jl. Teuku Umar Barat No. 45, Denpasar, Bali',
                'phone' => '+62 361 0000 101',
                'email' => 'denpasar@omna-agency.example',
                'is_headquarters' => false,
                'is_active' => true,
            ],
            [
                'code' => 'JKT',
                'name' => 'Cabang Jakarta',
                'city' => 'Jakarta',
                'address' => 'Jl. Jend. Sudirman Kav. 28, Jakarta Selatan, DKI Jakarta',
                'phone' => '+62 21 0000 202',
                'email' => 'jakarta@omna-agency.example',
                'is_headquarters' => false,
                'is_active' => true,
            ],
            [
                'code' => 'SBY',
                'name' => 'Cabang Surabaya',
                'city' => 'Surabaya',
                'address' => 'Jl. Raya Darmo No. 72, Surabaya, Jawa Timur',
                'phone' => '+62 31 0000 303',
                'email' => 'surabaya@omna-agency.example',
                'is_headquarters' => false,
                'is_active' => true,
            ],
        ];
        foreach ($branches as $branch) {
            DB::table('branches')->updateOrInsert(
                ['code' => $branch['code']],
                array_merge($branch, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 2. Countries
        $countries = [
            ['iso_code_2' => 'ID', 'iso_code_3' => 'IDN', 'name' => 'Indonesia', 'phone_code' => '+62'],
            ['iso_code_2' => 'US', 'iso_code_3' => 'USA', 'name' => 'United States', 'phone_code' => '+1'],
            ['iso_code_2' => 'SG', 'iso_code_3' => 'SGP', 'name' => 'Singapore', 'phone_code' => '+65'],
            ['iso_code_2' => 'AE', 'iso_code_3' => 'ARE', 'name' => 'United Arab Emirates', 'phone_code' => '+971'],
            ['iso_code_2' => 'QA', 'iso_code_3' => 'QAT', 'name' => 'Qatar', 'phone_code' => '+974'],
            ['iso_code_2' => 'MV', 'iso_code_3' => 'MDV', 'name' => 'Maldives', 'phone_code' => '+960'],
            ['iso_code_2' => 'DE', 'iso_code_3' => 'DEU', 'name' => 'Germany', 'phone_code' => '+49'],
            ['iso_code_2' => 'JP', 'iso_code_3' => 'JPN', 'name' => 'Japan', 'phone_code' => '+81'],
        ];
        foreach ($countries as $country) {
            DB::table('countries')->updateOrInsert(
                ['iso_code_2' => $country['iso_code_2']],
                array_merge($country, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        // 3. Currencies
        $currencies = [
            ['code' => 'IDR', 'name' => 'Indonesian Rupiah', 'symbol' => 'Rp', 'decimal_places' => 2],
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'decimal_places' => 2],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'decimal_places' => 2],
            ['code' => 'SGD', 'name' => 'Singapore Dollar', 'symbol' => 'S$', 'decimal_places' => 2],
            ['code' => 'AED', 'name' => 'UAE Dirham', 'symbol' => 'AED', 'decimal_places' => 2],
        ];
        foreach ($currencies as $currency) {
            DB::table('currencies')->updateOrInsert(
                ['code' => $currency['code']],
                array_merge($currency, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        // 4. Placement Tracks
        $tracks = [
            ['code' => 'cruise_ship', 'name' => 'Cruise Ship', 'description' => 'Penempatan awak kapal pesiar internasional'],
            ['code' => 'hospitality', 'name' => 'Hospitality', 'description' => 'Penempatan hotel, resort, restoran, dan fasilitas hospitality'],
        ];
        foreach ($tracks as $track) {
            DB::table('placement_tracks')->updateOrInsert(
                ['code' => $track['code']],
                array_merge($track, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        $cruiseTrackId = DB::table('placement_tracks')->where('code', 'cruise_ship')->value('id');
        $hospTrackId = DB::table('placement_tracks')->where('code', 'hospitality')->value('id');

        // 5. Departments & Job Positions
        $departments = [
            ['placement_track_id' => $cruiseTrackId, 'code' => 'CS-GALLEY', 'name' => 'Galley & Culinary'],
            ['placement_track_id' => $cruiseTrackId, 'code' => 'CS-FB', 'name' => 'Food & Beverage / Bar'],
            ['placement_track_id' => $cruiseTrackId, 'code' => 'CS-HK', 'name' => 'Housekeeping (Ship)'],
            ['placement_track_id' => $cruiseTrackId, 'code' => 'CS-DECK', 'name' => 'Deck & Engine Support'],
            ['placement_track_id' => $hospTrackId, 'code' => 'HP-FO', 'name' => 'Front Office'],
            ['placement_track_id' => $hospTrackId, 'code' => 'HP-HK', 'name' => 'Housekeeping'],
            ['placement_track_id' => $hospTrackId, 'code' => 'HP-FB', 'name' => 'Food & Beverage Service'],
            ['placement_track_id' => $hospTrackId, 'code' => 'HP-KITCHEN', 'name' => 'Kitchen / Culinary'],
            ['placement_track_id' => $hospTrackId, 'code' => 'HP-SPA', 'name' => 'Spa & Wellness'],
        ];
        foreach ($departments as $dept) {
            DB::table('departments')->updateOrInsert(
                ['code' => $dept['code']],
                array_merge($dept, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        $deptIds = DB::table('departments')->pluck('id', 'code');
        $positions = [
            ['department_id' => $deptIds['CS-GALLEY'], 'code' => 'CS-COOK', 'name' => 'Commis / Assistant Cook'],
            ['department_id' => $deptIds['CS-FB'], 'code' => 'CS-WAITER', 'name' => 'Assistant Waiter / Bartender'],
            ['department_id' => $deptIds['CS-HK'], 'code' => 'CS-CABIN', 'name' => 'Cabin Steward'],
            ['department_id' => $deptIds['HP-FO'], 'code' => 'HP-RECEP', 'name' => 'Front Desk Receptionist'],
            ['department_id' => $deptIds['HP-HK'], 'code' => 'HP-ROOM', 'name' => 'Room Attendant'],
            ['department_id' => $deptIds['HP-FB'], 'code' => 'HP-SERVER', 'name' => 'F&B Server / Waiter'],
            ['department_id' => $deptIds['HP-KITCHEN'], 'code' => 'HP-CHEF', 'name' => 'Commis Chef'],
            ['department_id' => $deptIds['HP-SPA'], 'code' => 'HP-THERAPIST', 'name' => 'Spa Therapist'],
        ];
        foreach ($positions as $pos) {
            DB::table('job_positions')->updateOrInsert(
                ['code' => $pos['code']],
                array_merge($pos, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        // 6. Candidate Statuses
        $statuses = [
            ['code' => 'registered', 'name' => 'Terdaftar', 'sort_order' => 10, 'is_terminal' => false],
            ['code' => 'profile_incomplete', 'name' => 'Profil Belum Lengkap', 'sort_order' => 20, 'is_terminal' => false],
            ['code' => 'verified', 'name' => 'Terverifikasi', 'sort_order' => 30, 'is_terminal' => false],
            ['code' => 'in_recruitment', 'name' => 'Dalam Seleksi', 'sort_order' => 40, 'is_terminal' => false],
            ['code' => 'selected', 'name' => 'Lolos Seleksi', 'sort_order' => 50, 'is_terminal' => false],
            ['code' => 'document_processing', 'name' => 'Proses Dokumen & Pelatihan', 'sort_order' => 60, 'is_terminal' => false],
            ['code' => 'ready_to_depart', 'name' => 'Siap Berangkat', 'sort_order' => 70, 'is_terminal' => false],
            ['code' => 'departed', 'name' => 'Sudah Berangkat', 'sort_order' => 80, 'is_terminal' => false],
            ['code' => 'deployed_active', 'name' => 'Aktif Bekerja / Onboard', 'sort_order' => 90, 'is_terminal' => false],
            ['code' => 'completed', 'name' => 'Selesai Kontrak', 'sort_order' => 100, 'is_terminal' => false],
            ['code' => 'on_hold', 'name' => 'Ditunda', 'sort_order' => 110, 'is_terminal' => false],
            ['code' => 'withdrawn', 'name' => 'Mengundurkan Diri', 'sort_order' => 120, 'is_terminal' => true],
            ['code' => 'rejected', 'name' => 'Ditolak', 'sort_order' => 130, 'is_terminal' => true],
            ['code' => 'blacklisted', 'name' => 'Diblokir', 'sort_order' => 140, 'is_terminal' => true],
        ];
        foreach ($statuses as $status) {
            DB::table('candidate_statuses')->updateOrInsert(
                ['code' => $status['code']],
                array_merge($status, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        // 7. Recruitment Stages
        $stages = [
            ['code' => 'application_received', 'name' => 'Aplikasi Diterima', 'sort_order' => 10],
            ['code' => 'admin_screening', 'name' => 'Screening Administrasi', 'sort_order' => 20],
            ['code' => 'internal_interview', 'name' => 'Interview Internal', 'sort_order' => 30],
            ['code' => 'language_competency_test', 'name' => 'Tes Bahasa & Kompetensi', 'sort_order' => 40],
            ['code' => 'employer_interview', 'name' => 'Interview Employer', 'sort_order' => 50],
            ['code' => 'final_selection', 'name' => 'Keputusan Seleksi', 'sort_order' => 60],
        ];
        foreach ($stages as $stage) {
            DB::table('recruitment_stages')->updateOrInsert(
                ['code' => $stage['code']],
                array_merge($stage, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        // 8. Document Types
        $docTypes = [
            ['code' => 'NATIONAL_ID', 'name' => 'KTP / Identitas Nasional', 'category' => 'identity', 'has_expiry' => false, 'expiry_reminder_days' => 0, 'is_sensitive' => true, 'requires_masking' => true],
            ['code' => 'PASSPORT', 'name' => 'Paspor', 'category' => 'travel', 'has_expiry' => true, 'expiry_reminder_days' => 180, 'is_sensitive' => true, 'requires_masking' => true],
            ['code' => 'SEAMAN_BOOK', 'name' => 'Buku Pelaut (Seafarer Book)', 'category' => 'maritime', 'has_expiry' => true, 'expiry_reminder_days' => 120, 'is_sensitive' => true, 'requires_masking' => true],
            ['code' => 'STCW_BST', 'name' => 'Sertifikat STCW / BST', 'category' => 'maritime', 'has_expiry' => true, 'expiry_reminder_days' => 120, 'is_sensitive' => false, 'requires_masking' => false],
            ['code' => 'MEDICAL_MARITIME', 'name' => 'Medical Clearance Maritim', 'category' => 'medical', 'has_expiry' => true, 'expiry_reminder_days' => 60, 'is_sensitive' => true, 'requires_masking' => false],
            ['code' => 'MEDICAL_GENERAL', 'name' => 'Medical Check-Up Penempatan', 'category' => 'medical', 'has_expiry' => true, 'expiry_reminder_days' => 60, 'is_sensitive' => true, 'requires_masking' => false],
            ['code' => 'WORK_VISA', 'name' => 'Visa Kerja / Izin Tinggal', 'category' => 'visa', 'has_expiry' => true, 'expiry_reminder_days' => 60, 'is_sensitive' => true, 'requires_masking' => true],
            ['code' => 'CREW_VISA', 'name' => 'Visa Kru / Transit', 'category' => 'visa', 'has_expiry' => true, 'expiry_reminder_days' => 60, 'is_sensitive' => true, 'requires_masking' => true],
            ['code' => 'EDUCATION_CERT', 'name' => 'Ijazah Pendidikan Terakhir', 'category' => 'education', 'has_expiry' => false, 'expiry_reminder_days' => 0, 'is_sensitive' => false, 'requires_masking' => false],
            ['code' => 'WORK_REF', 'name' => 'Surat Pengalaman Kerja', 'category' => 'employment', 'has_expiry' => false, 'expiry_reminder_days' => 0, 'is_sensitive' => false, 'requires_masking' => false],
            ['code' => 'PRIVACY_CONSENT', 'name' => 'Formulir Persetujuan Privasi Data', 'category' => 'consent', 'has_expiry' => false, 'expiry_reminder_days' => 0, 'is_sensitive' => true, 'requires_masking' => false],
        ];
        foreach ($docTypes as $doc) {
            DB::table('document_types')->updateOrInsert(
                ['code' => $doc['code']],
                array_merge($doc, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        // 9. Fee Types (configurable components, no hardcoded fee amounts)
        $feeTypes = [
            ['code' => 'DOC_PROCESSING', 'name' => 'Pengurusan Dokumen (Sesuai Kebijakan)', 'default_bill_to' => 'candidate', 'is_refundable' => false],
            ['code' => 'TRAINING_FEE', 'name' => 'Pelatihan & Sertifikasi', 'default_bill_to' => 'candidate', 'is_refundable' => false],
            ['code' => 'MEDICAL_CHECKUP', 'name' => 'Pemeriksaan Kesehatan (Medical)', 'default_bill_to' => 'candidate', 'is_refundable' => false],
            ['code' => 'EMPLOYER_PLACEMENT_FEE', 'name' => 'Biaya Jasa Penempatan (Employer/Partner)', 'default_bill_to' => 'employer', 'is_refundable' => false],
            ['code' => 'EMPLOYER_REIMBURSEMENT', 'name' => 'Reimbursement Tiket / Visa Employer', 'default_bill_to' => 'employer', 'is_refundable' => true],
        ];
        foreach ($feeTypes as $fee) {
            DB::table('fee_types')->updateOrInsert(
                ['code' => $fee['code']],
                array_merge($fee, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        // 10. Default Configurable Document Requirement Rules (Cruise Ship vs Hospitality)
        $docTypeIds = DB::table('document_types')->pluck('id', 'code');
        $defaultRules = [
            // Cruise Ship base rules
            ['placement_track_id' => $cruiseTrackId, 'document_type_id' => $docTypeIds['PASSPORT'], 'is_mandatory' => true, 'min_validity_days_before_departure' => 180, 'notes' => 'Paspor wajib berlaku minimal 6 bulan sebelum joining date'],
            ['placement_track_id' => $cruiseTrackId, 'document_type_id' => $docTypeIds['SEAMAN_BOOK'], 'is_mandatory' => true, 'min_validity_days_before_departure' => 180, 'notes' => 'Buku Pelaut aktif'],
            ['placement_track_id' => $cruiseTrackId, 'document_type_id' => $docTypeIds['STCW_BST'], 'is_mandatory' => true, 'min_validity_days_before_departure' => 90, 'notes' => 'Sertifikat keselamatan maritim sesuai posisi'],
            ['placement_track_id' => $cruiseTrackId, 'document_type_id' => $docTypeIds['MEDICAL_MARITIME'], 'is_mandatory' => true, 'min_validity_days_before_departure' => 60, 'notes' => 'Medical clearance maritim terakreditasi'],
            ['placement_track_id' => $cruiseTrackId, 'document_type_id' => $docTypeIds['CREW_VISA'], 'is_mandatory' => true, 'min_validity_days_before_departure' => 30, 'notes' => 'Visa kru/transit sesuai itinerary kapal'],
            // Hospitality base rules
            ['placement_track_id' => $hospTrackId, 'document_type_id' => $docTypeIds['PASSPORT'], 'is_mandatory' => true, 'min_validity_days_before_departure' => 180, 'notes' => 'Paspor wajib berlaku minimal 6 bulan'],
            ['placement_track_id' => $hospTrackId, 'document_type_id' => $docTypeIds['EDUCATION_CERT'], 'is_mandatory' => true, 'min_validity_days_before_departure' => null, 'notes' => 'Ijazah pendidikan terakhir'],
            ['placement_track_id' => $hospTrackId, 'document_type_id' => $docTypeIds['MEDICAL_GENERAL'], 'is_mandatory' => true, 'min_validity_days_before_departure' => 60, 'notes' => 'Hasil medical check-up sesuai ketentuan negara tujuan'],
            ['placement_track_id' => $hospTrackId, 'document_type_id' => $docTypeIds['WORK_VISA'], 'is_mandatory' => true, 'min_validity_days_before_departure' => 30, 'notes' => 'Visa kerja / izin tinggal negara tujuan'],
        ];
        foreach ($defaultRules as $rule) {
            DB::table('document_requirement_rules')->updateOrInsert(
                [
                    'placement_track_id' => $rule['placement_track_id'],
                    'document_type_id' => $rule['document_type_id'],
                    'job_position_id' => null,
                    'employer_id' => null,
                    'country_id' => null,
                ],
                array_merge($rule, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
