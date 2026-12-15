<?php

use App\Http\Controllers\App\Admin\ActivityLogController;
use App\Http\Controllers\App\Admin\BranchController;
use App\Http\Controllers\App\Admin\RoleController;
use App\Http\Controllers\App\Admin\UserManagementController;
use App\Http\Controllers\App\AgencyPartnerController;
use App\Http\Controllers\App\ApplicationController;
use App\Http\Controllers\App\ApprovalController;
use App\Http\Controllers\App\CandidateController;
use App\Http\Controllers\App\CandidateDocumentController;
use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\App\EmployerController;
use App\Http\Controllers\App\FinanceController;
use App\Http\Controllers\App\JobOrderController;
use App\Http\Controllers\App\MasterData\DocumentRuleController;
use App\Http\Controllers\App\MonitoringController;
use App\Http\Controllers\App\PlacementController;
use App\Http\Controllers\App\ReportController;
use App\Http\Controllers\App\TrainingController;
use App\Http\Controllers\Auth\PortalAuthController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\Portal\PortalApplicationController;
use App\Http\Controllers\Portal\PortalDashboardController;
use App\Http\Controllers\Portal\PortalDocumentController;
use App\Http\Controllers\Portal\PortalInvoiceController;
use App\Http\Controllers\Portal\PortalProfileController;
use App\Http\Controllers\Public\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

// Staff Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [StaffAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [StaffAuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');

    // Candidate Portal Authentication & Self-Registration
    Route::get('/portal/login', [PortalAuthController::class, 'showLogin'])->name('portal.login');
    Route::post('/portal/login', [PortalAuthController::class, 'login'])->middleware('throttle:login')->name('portal.login.attempt');
    Route::get('/portal/register', [PortalAuthController::class, 'showRegister'])->name('portal.register');
    Route::post('/portal/register', [PortalAuthController::class, 'register'])->middleware('throttle:login')->name('portal.register.store');
});

Route::post('/logout', [StaffAuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::post('/portal/logout', [PortalAuthController::class, 'logout'])->middleware('auth')->name('portal.logout');

// Authorized Private File Download (Staff with permission OR Candidate owning the file)
Route::get('/files/{uuid}/download', [FileDownloadController::class, 'download'])
    ->middleware(['auth', 'user.active'])
    ->name('files.download');

// Back-Office Staff Area (/app)
Route::prefix('app')
    ->name('app.')
    ->middleware(['auth', 'user.active', 'user.type:staff'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        // Candidates
        Route::get('/candidates', [CandidateController::class, 'index'])
            ->middleware('permission:candidates.view')
            ->name('candidates.index');
        Route::get('/candidates/create', [CandidateController::class, 'create'])
            ->middleware('permission:candidates.create')
            ->name('candidates.create');
        Route::post('/candidates', [CandidateController::class, 'store'])
            ->middleware('permission:candidates.create')
            ->name('candidates.store');
        Route::get('/candidates/{candidate}', [CandidateController::class, 'show'])
            ->middleware('permission:candidates.view')
            ->name('candidates.show');
        Route::patch('/candidates/{candidate}/status', [CandidateController::class, 'updateStatus'])
            ->middleware('permission:candidates.update')
            ->name('candidates.update-status');
        Route::post('/candidates/{candidate}/notes', [CandidateController::class, 'storeNote'])
            ->middleware('permission:candidates.notes.manage')
            ->name('candidates.notes.store');

        // Candidate Documents & Verification Queue
        Route::post('/candidates/{candidate}/documents', [CandidateDocumentController::class, 'store'])
            ->middleware('permission:documents.upload')
            ->name('candidates.documents.store');
        Route::patch('/documents/{document}/review', [CandidateDocumentController::class, 'review'])
            ->middleware('permission:documents.verify')
            ->name('documents.review');
        Route::get('/documents/{document}/reveal', [CandidateDocumentController::class, 'revealNumber'])
            ->middleware('permission:documents.view_unmasked')
            ->name('documents.reveal');
        Route::get('/documents/queue', [CandidateDocumentController::class, 'queue'])
            ->middleware('permission:documents.view')
            ->name('documents.queue');
        Route::get('/documents/expiring', [CandidateDocumentController::class, 'expiring'])
            ->middleware('permission:documents.view')
            ->name('documents.expiring');

        // Master Data: Document Requirement Rules
        Route::prefix('master')->name('master.')->middleware('permission:master.manage')->group(function () {
            Route::get('/document-rules', [DocumentRuleController::class, 'index'])->name('document-rules.index');
            Route::post('/document-rules', [DocumentRuleController::class, 'store'])->name('document-rules.store');
            Route::patch('/document-rules/{rule}/toggle', [DocumentRuleController::class, 'toggleActive'])->name('document-rules.toggle');
        });

        // Employers & Agency Partners
        Route::get('/employers', [EmployerController::class, 'index'])
            ->middleware('permission:employers.view')
            ->name('employers.index');
        Route::post('/employers', [EmployerController::class, 'store'])
            ->middleware('permission:employers.manage')
            ->name('employers.store');
        Route::patch('/employers/{employer}/verify', [EmployerController::class, 'verify'])
            ->middleware('permission:employers.verify')
            ->name('employers.verify');
        Route::post('/employers/{employer}/ships', [EmployerController::class, 'storeShip'])
            ->middleware('permission:employers.manage')
            ->name('employers.ships.store');
        Route::post('/employers/{employer}/facilities', [EmployerController::class, 'storeFacility'])
            ->middleware('permission:employers.manage')
            ->name('employers.facilities.store');

        Route::get('/partners', [AgencyPartnerController::class, 'index'])
            ->middleware('permission:employers.view')
            ->name('partners.index');
        Route::post('/partners', [AgencyPartnerController::class, 'store'])
            ->middleware('permission:employers.manage')
            ->name('partners.store');
        Route::patch('/partners/{partner}/verify', [AgencyPartnerController::class, 'verify'])
            ->middleware('permission:employers.verify')
            ->name('partners.verify');

        // Job Orders
        Route::get('/job-orders', [JobOrderController::class, 'index'])
            ->middleware('permission:job_orders.view')
            ->name('job-orders.index');
        Route::get('/job-orders/create', [JobOrderController::class, 'create'])
            ->middleware('permission:job_orders.manage')
            ->name('job-orders.create');
        Route::post('/job-orders', [JobOrderController::class, 'store'])
            ->middleware('permission:job_orders.manage')
            ->name('job-orders.store');
        Route::get('/job-orders/{jobOrder}', [JobOrderController::class, 'show'])
            ->middleware('permission:job_orders.view')
            ->name('job-orders.show');
        Route::post('/job-orders/{jobOrder}/requirements', [JobOrderController::class, 'storeRequirement'])
            ->middleware('permission:job_orders.manage')
            ->name('job-orders.requirements.store');

        // Recruitment Pipeline & Selection
        Route::get('/applications', [ApplicationController::class, 'index'])
            ->middleware('permission:recruitment.view')
            ->name('applications.index');
        Route::post('/applications', [ApplicationController::class, 'store'])
            ->middleware('permission:recruitment.manage')
            ->name('applications.store');
        Route::get('/applications/{application}', [ApplicationController::class, 'show'])
            ->middleware('permission:recruitment.view')
            ->name('applications.show');
        Route::patch('/applications/{application}/stage', [ApplicationController::class, 'advanceStage'])
            ->middleware('permission:recruitment.manage')
            ->name('applications.stage');
        Route::post('/applications/{application}/interviews', [ApplicationController::class, 'scheduleInterview'])
            ->middleware('permission:recruitment.manage')
            ->name('applications.interviews.store');
        Route::post('/applications/{application}/assessments', [ApplicationController::class, 'recordAssessment'])
            ->middleware('permission:recruitment.manage')
            ->name('applications.assessments.store');
        Route::post('/applications/{application}/decisions', [ApplicationController::class, 'recordDecision'])
            ->middleware('permission:recruitment.manage')
            ->name('applications.decisions.store');

        // Trainings & Certifications
        Route::get('/trainings', [TrainingController::class, 'index'])
            ->middleware('permission:trainings.view')
            ->name('trainings.index');
        Route::post('/trainings', [TrainingController::class, 'store'])
            ->middleware('permission:trainings.manage')
            ->name('trainings.store');
        Route::post('/training-sessions', [TrainingController::class, 'storeSession'])
            ->middleware('permission:trainings.manage')
            ->name('training-sessions.store');
        Route::post('/training-sessions/{session}/participants', [TrainingController::class, 'enrollParticipant'])
            ->middleware('permission:trainings.manage')
            ->name('training-sessions.participants.store');
        Route::post('/certificates', [TrainingController::class, 'storeCertificate'])
            ->middleware('permission:trainings.manage')
            ->name('certificates.store');

        // Placements, Contracts, Pre-Departure Checklist & Departures
        Route::get('/placements', [PlacementController::class, 'index'])
            ->middleware('permission:placements.view')
            ->name('placements.index');
        Route::post('/placements/from-application', [PlacementController::class, 'storeFromApplication'])
            ->middleware('permission:placements.manage')
            ->name('placements.store-from-application');
        Route::get('/placements/{placement}', [PlacementController::class, 'show'])
            ->middleware('permission:placements.view')
            ->name('placements.show');
        Route::post('/placements/{placement}/assignment', [PlacementController::class, 'saveTrackAssignment'])
            ->middleware('permission:placements.manage')
            ->name('placements.assignment.save');
        Route::post('/placements/{placement}/contracts', [PlacementController::class, 'storeContract'])
            ->middleware('permission:placements.manage')
            ->name('placements.contracts.store');
        Route::patch('/contracts/{contract}/sign', [PlacementController::class, 'signContract'])
            ->middleware('permission:placements.manage')
            ->name('contracts.sign');
        Route::patch('/checklist-items/{item}/toggle', [PlacementController::class, 'toggleChecklistItem'])
            ->middleware('permission:placements.manage')
            ->name('checklist-items.toggle');
        Route::patch('/placements/{placement}/briefing', [PlacementController::class, 'completeBriefing'])
            ->middleware('permission:placements.manage')
            ->name('placements.briefing');
        Route::post('/placements/{placement}/ready-to-depart', [PlacementController::class, 'markReadyToDepart'])
            ->middleware('permission:placements.manage')
            ->name('placements.ready-to-depart');
        Route::post('/placements/{placement}/override', [PlacementController::class, 'requestOverride'])
            ->middleware('permission:departures.override.request')
            ->name('placements.override.request');

        // Manager Approvals (Departure Override, etc.)
        Route::get('/approvals', [ApprovalController::class, 'index'])
            ->middleware('permission:departures.override.approve')
            ->name('approvals.index');
        Route::patch('/approvals/{approval}/decide', [ApprovalController::class, 'decide'])
            ->middleware('permission:departures.override.approve')
            ->name('approvals.decide');

        // Finance (Dual-Schema: Candidate & Employer/Partner + Agency Expenses)
        Route::prefix('finance')->name('finance.')->group(function () {
            Route::get('/invoices', [FinanceController::class, 'invoices'])
                ->middleware('permission:finance.view')
                ->name('invoices');
            Route::post('/invoices', [FinanceController::class, 'storeInvoice'])
                ->middleware('permission:finance.manage')
                ->name('invoices.store');
            Route::post('/invoices/{invoice}/payments', [FinanceController::class, 'storePayment'])
                ->middleware('permission:finance.manage')
                ->name('invoices.payments.store');
            Route::post('/invoices/{invoice}/void-request', [FinanceController::class, 'requestVoid'])
                ->middleware('permission:finance.manage')
                ->name('invoices.void-request');

            Route::get('/expenses', [FinanceController::class, 'expenses'])
                ->middleware('permission:finance.view')
                ->name('expenses');
            Route::post('/expenses', [FinanceController::class, 'storeExpense'])
                ->middleware('permission:finance.manage')
                ->name('expenses.store');

            Route::get('/approvals', [FinanceController::class, 'approvals'])
                ->middleware('permission:finance.approve')
                ->name('approvals');
            Route::patch('/approvals/{approval}/decide', [FinanceController::class, 'decideApproval'])
                ->middleware('permission:finance.approve')
                ->name('approvals.decide');
        });

        // Post-Placement Monitoring
        Route::get('/monitoring', [MonitoringController::class, 'index'])
            ->middleware('permission:monitoring.view')
            ->name('monitoring.index');
        Route::post('/monitoring/checkins', [MonitoringController::class, 'storeCheckin'])
            ->middleware('permission:monitoring.manage')
            ->name('monitoring.checkins.store');
        Route::post('/monitoring/issues', [MonitoringController::class, 'storeIssue'])
            ->middleware('permission:monitoring.manage')
            ->name('monitoring.issues.store');
        Route::post('/monitoring/repatriations', [MonitoringController::class, 'storeRepatriation'])
            ->middleware('permission:monitoring.manage')
            ->name('monitoring.repatriations.store');

        // Reports & Export
        Route::get('/reports', [ReportController::class, 'index'])
            ->middleware('permission:reports.view')
            ->name('reports.index');
        Route::get('/reports/candidates/export', [ReportController::class, 'exportCandidatesCsv'])
            ->middleware('permission:reports.export')
            ->name('reports.candidates.export');

        // Administration
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::middleware('permission:users.manage')->group(function () {
                Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
                Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
                Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
                Route::patch('/users/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])->name('users.toggle-active');

                Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
                Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
                Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
            });

            Route::get('/roles', [RoleController::class, 'index'])
                ->middleware('permission:roles.manage')
                ->name('roles.index');

            Route::get('/audit-logs', [ActivityLogController::class, 'index'])
                ->middleware('permission:audit_logs.view')
                ->name('audit-logs.index');
        });
    });

// Candidate Self-Service Portal (/portal)
Route::prefix('portal')
    ->name('portal.')
    ->middleware(['auth', 'user.active', 'user.type:candidate'])
    ->group(function () {
        Route::get('/dashboard', [PortalDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [PortalProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [PortalProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/educations', [PortalProfileController::class, 'storeEducation'])->name('profile.educations.store');
        Route::post('/profile/experiences', [PortalProfileController::class, 'storeExperience'])->name('profile.experiences.store');
        Route::post('/profile/emergency-contacts', [PortalProfileController::class, 'storeEmergencyContact'])->name('profile.emergency-contacts.store');

        Route::get('/documents', [PortalDocumentController::class, 'index'])->name('documents.index');
        Route::post('/documents', [PortalDocumentController::class, 'store'])->name('documents.store');

        Route::get('/applications', [PortalApplicationController::class, 'index'])->name('applications.index');
        Route::post('/applications', [PortalApplicationController::class, 'store'])->name('applications.store');

        Route::get('/invoices', [PortalInvoiceController::class, 'index'])->name('invoices.index');
    });
