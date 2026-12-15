<?php

use App\Http\Controllers\App\Admin\ActivityLogController;
use App\Http\Controllers\App\Admin\BranchController;
use App\Http\Controllers\App\Admin\RoleController;
use App\Http\Controllers\App\Admin\UserManagementController;
use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\Auth\PortalAuthController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\Portal\PortalDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->isCandidate() ? 'portal.dashboard' : 'app.dashboard');
    }

    return redirect()->route('login');
})->name('home');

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

// Back-Office Staff Area (/app)
Route::prefix('app')
    ->name('app.')
    ->middleware(['auth', 'user.active', 'user.type:staff'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::middleware('permission:users.manage')->group(function () {
                Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
                Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
                Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
                Route::patch('/users/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])->name('users.toggle-active');

                Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
                Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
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
    });
