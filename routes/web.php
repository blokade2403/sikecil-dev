<?php

use App\Http\Controllers\AccidentReportController;
use App\Http\Controllers\AparCheckController;
use App\Http\Controllers\AparController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeHealthCheckController;
use App\Http\Controllers\EmployeeMedicalCheckController;
use App\Http\Controllers\FitnessProgramController;
use App\Http\Controllers\HiradcController;
use App\Http\Controllers\MasterBackend\SettingInput\JudulHeaderController;
use App\Http\Controllers\MasterBackend\SettingInput\TahunAnggaranController;
use App\Http\Controllers\MasterBackend\SettingUser\PositionController;
use App\Http\Controllers\MasterBackend\SettingUser\RoleController;
use App\Http\Controllers\MasterBackend\SettingUser\RoleUserController;
use App\Http\Controllers\MasterBackend\SettingUser\UnitController;
use App\Http\Controllers\MasterBackend\UserProfil\UserController;
use App\Models\MasterBackend\SettingInput\JudulHeader;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::get('/', function () {
        $header = JudulHeader::first();
        return view('landing.index', compact('header'));
    })->name('landing');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/apar/qr/{kode}', [AparController::class, 'detailQR'])->name('apar.detail.qr');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::prefix('setting-user')->group(function () {
        Route::resource('units', UnitController::class);
        Route::resource('positions', PositionController::class);
        Route::resource('roles', RoleController::class);
        Route::get('role-user', [RoleUserController::class, 'index'])->name('role_user.index');
        Route::post('role-user/assign', [RoleUserController::class, 'assign'])->name(
            'role_user.assign',
        );
        Route::delete('role-user/{user}/{role}', [RoleUserController::class, 'remove'])->name(
            'role_user.remove',
        );
    });

    Route::prefix('apars')->group(function () {
        Route::resource('apar', AparController::class);
        Route::get('/apar-check/{id}', [AparCheckController::class, 'create'])
            ->name('apar.check.create');
        Route::post('/apar-check', [AparCheckController::class, 'store'])
            ->name('apar.check.store');
        Route::put('/apar/{id}', [AparController::class, 'update'])
            ->name('apar.update');
        Route::delete('/apar/{id}', [AparController::class, 'destroy'])
            ->name('apar.destroy');
    });

    Route::prefix('employees')->group(function () {
        Route::resource(
            'employees',
            EmployeeController::class
        );
    });

    Route::prefix('health-checks')->group(function () {
        Route::resource(
            'health-checks',
            EmployeeHealthCheckController::class
        );
        Route::get(
            '/health-checks/detail/{id}',
            [EmployeeHealthCheckController::class, 'detail']
        )->name('health-checks.detail');
        Route::get(
            '/fitness-program/{id}',
            [FitnessProgramController::class, 'create']
        )->name('fitness-program.create');

        Route::post(
            '/fitness-program/store',
            [FitnessProgramController::class, 'store']
        )->name('fitness-program.store');
        Route::get(
            '/fitness-program/{id}/pdf',
            [FitnessProgramController::class, 'downloadPdf']
        )->name('fitness-program.pdf');
    });

    Route::prefix('accident-report')->group(function () {
        Route::resource('accidents', AccidentReportController::class);
        Route::get(
            'accident/{id}/pdf',
            [AccidentReportController::class, 'exportPdf']
        )->name('exportPdf.pdf');
    });

    Route::prefix('user-profil')->group(function () {
        Route::resource('users', UserController::class);
        Route::put('users/{id}/update-status', [UserController::class, 'updateStatus'])->name(
            'update.status',
        );
    });

    Route::prefix('Hira-dc')->group(function () {
        Route::resource('hiradc', HiradcController::class);
        Route::get('hiradc-matrix', [HiradcController::class, 'matrix'])
            ->name('hiradc.matrix');
        Route::get('hiradc-dashboard', [HiradcController::class, 'dashboard'])
            ->name('hiradc.dashboard');
        Route::get('hiradc-export', [HiradcController::class, 'exportPdf'])
            ->name('hiradc.export');
        Route::get('{id}/submit', [HiradcController::class, 'submit'])
            ->name('hiradc.submit');
        Route::get('{id}/approve', [HiradcController::class, 'approve'])
            ->name('hiradc.approve');
        Route::get('{id}/reject', [HiradcController::class, 'reject'])
            ->name('hiradc.reject');
    });

    Route::prefix('setting-input')->group(function () {
        Route::resource('tahun_anggarans', TahunAnggaranController::class);
        Route::resource('judul_headers', JudulHeaderController::class);
    });
});
