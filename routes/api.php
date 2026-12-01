<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\LeaveRequestController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\EmployeeController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\Admin\LeaveApprovalController;
use App\Http\Controllers\Api\Admin\ReportController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// BLOK ORANG 3 (BACKEND & DATABASE DEVELOPER 1) - AUTH, PROFIL, IZIN, NOTIF
// =========================================================================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::put('/auth/change-password', [AuthController::class, 'changePassword']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markRead']);

    // Pengajuan Izin/Sakit/Cuti (Karyawan & Manager)
    Route::middleware('role:karyawan,manager')->prefix('leaves')->group(function () {
        Route::post('/', [LeaveRequestController::class, 'store']);
        Route::get('/my-requests', [LeaveRequestController::class, 'myIndex']);
    });
});

// =========================================================================
// BLOK ORANG 4 (BACKEND & DATABASE DEVELOPER 2) - ABSENSI & PANEL ADMIN/MGR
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

        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::get('/employees/{id}', [EmployeeController::class, 'show']);

        Route::get('/settings', [SettingController::class, 'show']);

        Route::get('/leaves', [LeaveApprovalController::class, 'index']);
        Route::put('/leaves/{id}/status', [LeaveApprovalController::class, 'decide']);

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