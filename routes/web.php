<?php

use Illuminate\Support\Facades\Route;

// =====================================================================
// === BLOK ORANG 5 (FRONTEND 1 - AUTH & HALAMAN KARYAWAN) ===
// =====================================================================
Route::view('/', 'auth.splash')->name('splash');
Route::view('/onboarding', 'auth.onboarding')->name('onboarding');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/forgot-password', 'auth.forgot-password')->name('forgot-password');
Route::view('/reset-password', 'auth.reset-password')->name('reset-password');
Route::view('/change-password', 'auth.change-password')->name('change-password');

Route::prefix('employee')->group(function () {
    Route::view('/home', 'employee.home')->name('employee.home');
    Route::view('/check-in', 'employee.check-in')->name('employee.check-in');
    Route::view('/check-out', 'employee.check-out')->name('employee.check-out');
    Route::view('/attendance-result', 'employee.attendance-result')->name('employee.attendance-result');
    Route::view('/history', 'employee.history')->name('employee.history');
    Route::get('/history/{id}', fn ($id) => view('employee.history-detail', ['id' => $id]))->name('employee.history.show');
    Route::view('/leaves', 'employee.leaves.create')->name('employee.leaves.create');
    Route::view('/leaves/status', 'employee.leaves.status')->name('employee.leaves.status');
    Route::view('/notifications', 'employee.notifications')->name('employee.notifications');
    Route::view('/profile', 'employee.profile')->name('employee.profile');
    Route::view('/profile/edit', 'employee.profile-edit')->name('employee.profile.edit');
});

// =====================================================================
// === BLOK ORANG 6 (FRONTEND 2 - PANEL ADMIN & MANAGER) ===
// =====================================================================
Route::prefix('admin')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('admin.dashboard');
    Route::view('/employees', 'admin.employees.index')->name('admin.employees.index');
    Route::get('/employees/{id}', fn ($id) => view('admin.employees.show', ['id' => $id]))->name('admin.employees.show');
    Route::view('/leaves', 'admin.leaves.index')->name('admin.leaves.index');
    Route::view('/recap', 'admin.recap.index')->name('admin.recap.index');
    Route::view('/reports', 'admin.reports.index')->name('admin.reports.index');
    Route::view('/settings/location', 'admin.settings.location')->name('admin.settings.location');
    Route::view('/settings/hours', 'admin.settings.hours')->name('admin.settings.hours');
    Route::view('/profile', 'admin.profile')->name('admin.profile');
});