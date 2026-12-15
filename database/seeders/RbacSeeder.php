<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $rolesData = [
            ['name' => 'super_admin', 'display_name' => 'Super Admin', 'scope' => 'global', 'is_system' => true],
            ['name' => 'administrator', 'display_name' => 'Administrator', 'scope' => 'global', 'is_system' => true],
            ['name' => 'manager', 'display_name' => 'Manager', 'scope' => 'global', 'is_system' => true],
            ['name' => 'marketing', 'display_name' => 'Marketing / Applicant Relations', 'scope' => 'branch', 'is_system' => true],
            ['name' => 'recruitment_officer', 'display_name' => 'Recruitment Officer', 'scope' => 'branch', 'is_system' => true],
            ['name' => 'document_officer', 'display_name' => 'Document Officer', 'scope' => 'branch', 'is_system' => true],
            ['name' => 'training_officer', 'display_name' => 'Training Officer', 'scope' => 'branch', 'is_system' => true],
            ['name' => 'placement_officer', 'display_name' => 'Placement Officer', 'scope' => 'branch', 'is_system' => true],
            ['name' => 'finance_officer', 'display_name' => 'Finance Officer', 'scope' => 'branch', 'is_system' => true],
            ['name' => 'auditor', 'display_name' => 'Auditor / Viewer', 'scope' => 'global', 'is_system' => true],
            ['name' => 'candidate', 'display_name' => 'Kandidat (Portal Mandiri)', 'scope' => 'self', 'is_system' => true],
        ];

        $roles = [];
        foreach ($rolesData as $data) {
            $roles[$data['name']] = Role::updateOrCreate(['name' => $data['name']], $data);
        }

        $permissionsData = [
            // Dashboard
            ['name' => 'dashboard.view', 'module' => 'dashboard', 'display_name' => 'Lihat Dashboard'],
            ['name' => 'dashboard.view_finance', 'module' => 'dashboard', 'display_name' => 'Lihat Ringkasan Keuangan di Dashboard'],

            // Candidates
            ['name' => 'candidates.view', 'module' => 'candidates', 'display_name' => 'Lihat Daftar & Detail Kandidat'],
            ['name' => 'candidates.create', 'module' => 'candidates', 'display_name' => 'Daftarkan Kandidat Baru'],
            ['name' => 'candidates.update', 'module' => 'candidates', 'display_name' => 'Ubah Data Kandidat'],
            ['name' => 'candidates.delete', 'module' => 'candidates', 'display_name' => 'Nonaktifkan / Soft-Delete Kandidat'],
            ['name' => 'candidates.notes.view', 'module' => 'candidates', 'display_name' => 'Lihat Catatan Internal Kandidat'],
            ['name' => 'candidates.notes.manage', 'module' => 'candidates', 'display_name' => 'Kelola Catatan Internal Kandidat'],

            // Documents
            ['name' => 'documents.view', 'module' => 'documents', 'display_name' => 'Lihat Daftar Dokumen Kandidat'],
            ['name' => 'documents.upload', 'module' => 'documents', 'display_name' => 'Unggah Dokumen Kandidat'],
            ['name' => 'documents.verify', 'module' => 'documents', 'display_name' => 'Verifikasi / Tolak / Revisi Dokumen'],
            ['name' => 'documents.download', 'module' => 'documents', 'display_name' => 'Unduh File Dokumen Privat'],
            ['name' => 'documents.view_unmasked', 'module' => 'documents', 'display_name' => 'Lihat Nomor Identitas/Dokumen Penuh'],

            // Employers & Recruitment
            ['name' => 'employers.view', 'module' => 'recruitment', 'display_name' => 'Lihat Employer & Partner'],
            ['name' => 'employers.manage', 'module' => 'recruitment', 'display_name' => 'Kelola Employer & Partner'],
            ['name' => 'employers.verify', 'module' => 'recruitment', 'display_name' => 'Verifikasi Employer & Partner'],
            ['name' => 'job_orders.view', 'module' => 'recruitment', 'display_name' => 'Lihat Lowongan / Job Order'],
            ['name' => 'job_orders.manage', 'module' => 'recruitment', 'display_name' => 'Kelola Lowongan / Job Order'],
            ['name' => 'recruitment.view', 'module' => 'recruitment', 'display_name' => 'Lihat Pipeline & Seleksi'],
            ['name' => 'recruitment.manage', 'module' => 'recruitment', 'display_name' => 'Kelola Aplikasi, Interview & Seleksi'],

            // Trainings
            ['name' => 'trainings.view', 'module' => 'trainings', 'display_name' => 'Lihat Pelatihan & Sertifikasi'],
            ['name' => 'trainings.manage', 'module' => 'trainings', 'display_name' => 'Kelola Pelatihan, Sesi & Sertifikat'],

            // Placements, Contracts & Departures
            ['name' => 'placements.view', 'module' => 'placements', 'display_name' => 'Lihat Penempatan, Kontrak & Keberangkatan'],
            ['name' => 'placements.manage', 'module' => 'placements', 'display_name' => 'Kelola Penempatan, Kontrak & Keberangkatan'],
            ['name' => 'departures.override.request', 'module' => 'placements', 'display_name' => 'Ajukan Override Kesiapan Keberangkatan'],
            ['name' => 'departures.override.approve', 'module' => 'placements', 'display_name' => 'Setujui Override Kesiapan Keberangkatan'],
            ['name' => 'monitoring.view', 'module' => 'monitoring', 'display_name' => 'Lihat Monitoring Pasca-Penempatan'],
            ['name' => 'monitoring.manage', 'module' => 'monitoring', 'display_name' => 'Kelola Check-in, Keluhan & Repatriasi'],
            ['name' => 'monitoring.issues.confidential', 'module' => 'monitoring', 'display_name' => 'Akses Laporan Keluhan Rahasia'],

            // Finance
            ['name' => 'finance.view', 'module' => 'finance', 'display_name' => 'Lihat Modul Keuangan'],
            ['name' => 'finance.manage', 'module' => 'finance', 'display_name' => 'Kelola Invoice, Pembayaran & Pengeluaran'],
            ['name' => 'finance.approve', 'module' => 'finance', 'display_name' => 'Setujui Void, Refund & Pengeluaran'],

            // Reports & Admin
            ['name' => 'reports.view', 'module' => 'reports', 'display_name' => 'Lihat Laporan'],
            ['name' => 'reports.export', 'module' => 'reports', 'display_name' => 'Ekspor Laporan'],
            ['name' => 'master.manage', 'module' => 'admin', 'display_name' => 'Kelola Master Data & Aturan'],
            ['name' => 'users.manage', 'module' => 'admin', 'display_name' => 'Kelola Pengguna & Cabang'],
            ['name' => 'roles.manage', 'module' => 'admin', 'display_name' => 'Kelola Role & Permission'],
            ['name' => 'audit_logs.view', 'module' => 'admin', 'display_name' => 'Lihat Audit Log'],
        ];

        $permissions = [];
        foreach ($permissionsData as $data) {
            $permissions[$data['name']] = Permission::updateOrCreate(['name' => $data['name']], $data);
        }

        $rolePermissions = [
            'super_admin' => array_keys($permissions),
            'administrator' => [
                'dashboard.view', 'candidates.view', 'candidates.create', 'candidates.update', 'candidates.delete',
                'candidates.notes.view', 'documents.view', 'employers.view', 'employers.manage',
                'job_orders.view', 'job_orders.manage', 'recruitment.view', 'trainings.view', 'placements.view',
                'reports.view', 'reports.export', 'master.manage', 'users.manage',
            ],
            'manager' => [
                'dashboard.view', 'dashboard.view_finance', 'candidates.view', 'candidates.notes.view', 'candidates.notes.manage',
                'documents.view', 'documents.download', 'documents.view_unmasked',
                'employers.view', 'employers.verify', 'job_orders.view', 'recruitment.view',
                'trainings.view', 'placements.view', 'departures.override.approve',
                'monitoring.view', 'monitoring.issues.confidential',
                'finance.view', 'finance.approve', 'reports.view', 'reports.export', 'audit_logs.view',
            ],
            'marketing' => [
                'dashboard.view', 'candidates.view', 'candidates.create', 'candidates.update',
                'candidates.notes.view', 'candidates.notes.manage', 'documents.view', 'documents.upload',
                'employers.view', 'job_orders.view', 'reports.view',
            ],
            'recruitment_officer' => [
                'dashboard.view', 'candidates.view', 'candidates.update', 'candidates.notes.view', 'candidates.notes.manage',
                'documents.view', 'documents.download', 'employers.view', 'employers.manage',
                'job_orders.view', 'job_orders.manage', 'recruitment.view', 'recruitment.manage',
                'trainings.view', 'placements.view', 'reports.view', 'reports.export',
            ],
            'document_officer' => [
                'dashboard.view', 'candidates.view', 'candidates.notes.view', 'candidates.notes.manage',
                'documents.view', 'documents.upload', 'documents.verify', 'documents.download', 'documents.view_unmasked',
                'trainings.view', 'placements.view', 'master.manage', 'reports.view', 'reports.export',
            ],
            'training_officer' => [
                'dashboard.view', 'candidates.view', 'candidates.notes.view', 'candidates.notes.manage',
                'documents.view', 'documents.download', 'trainings.view', 'trainings.manage',
                'placements.view', 'reports.view', 'reports.export',
            ],
            'placement_officer' => [
                'dashboard.view', 'candidates.view', 'candidates.update', 'candidates.notes.view', 'candidates.notes.manage',
                'documents.view', 'documents.download', 'documents.view_unmasked',
                'employers.view', 'employers.manage', 'job_orders.view', 'recruitment.view', 'trainings.view',
                'placements.view', 'placements.manage', 'departures.override.request',
                'monitoring.view', 'monitoring.manage', 'monitoring.issues.confidential',
                'finance.view', 'reports.view', 'reports.export',
            ],
            'finance_officer' => [
                'dashboard.view', 'dashboard.view_finance', 'candidates.view', 'documents.download',
                'employers.view', 'placements.view', 'finance.view', 'finance.manage',
                'master.manage', 'reports.view', 'reports.export',
            ],
            'auditor' => [
                'dashboard.view', 'dashboard.view_finance', 'candidates.view', 'candidates.notes.view',
                'documents.view', 'documents.download', 'documents.view_unmasked',
                'employers.view', 'job_orders.view', 'recruitment.view', 'trainings.view',
                'placements.view', 'monitoring.view', 'monitoring.issues.confidential',
                'finance.view', 'reports.view', 'reports.export', 'audit_logs.view',
            ],
            'candidate' => [],
        ];

        foreach ($rolePermissions as $roleName => $permNames) {
            $permIds = collect($permNames)->map(fn (string $name) => $permissions[$name]->id)->all();
            $roles[$roleName]->permissions()->sync($permIds);
        }
    }
}
