<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\EmployeeController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\Admin\LeaveApprovalController;
use App\Http\Controllers\Api\Admin\ReportController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// BLOK ORANG 4 (BACKEND & DATABASE DEVELOPER 2) - DILARANG EDIT BLOK ATAS
// =========================================================================
Route::middleware('auth:sanctum')->group(function () {

    // 1. Mesin Inti Absensi & Riwayat (Karyawan & Manager)
    Route::middleware('role:karyawan,manager')->prefix('attendance')->group(function () {
        Route::get('/today', [AttendanceController::class, 'today']);
        Route::post('/check-in', [AttendanceController::class, 'checkIn']);
        Route::post('/check-out', [AttendanceController::class, 'checkOut']);
        Route::get('/history', [AttendanceController::class, 'history']);
        Route::get('/history/{id}', [AttendanceController::class, 'show']);
    });

    // 2. Panel Manajemen Bersama (Admin & Manager)
    Route::middleware('role:admin,manager')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Karyawan (Read-Only untuk Manager & Admin)
        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::get('/employees/{id}', [EmployeeController::class, 'show']);

        // Info Pengaturan Kantor (Read-Only untuk Manager & Admin)
        Route::get('/settings', [SettingController::class, 'show']);

        // Persetujuan Izin / Sakit / Cuti
        Route::get('/leaves', [LeaveApprovalController::class, 'index']);
        Route::put('/leaves/{id}/status', [LeaveApprovalController::class, 'decide']);

        // Rekapitulasi Presensi & Export PDF / Excel
        Route::get('/reports', [ReportController::class, 'index']);
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf']);
        Route::get('/reports/export/excel', [ReportController::class, 'exportExcel']);
    });

    // 3. Konfigurasi & CRUD Master Data (Khusus Role: Admin)
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::post('/employees', [EmployeeController::class, 'store']);
        Route::put('/employees/{id}', [EmployeeController::class, 'update']);
        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);

        Route::put('/settings/location', [SettingController::class, 'updateLocation']);
        Route::put('/settings/hours', [SettingController::class, 'updateHours']);
    });
});