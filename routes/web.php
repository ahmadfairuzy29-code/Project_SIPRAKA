<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// =====================================================================
// === BLOK ORANG 6 (FRONTEND 2 - PANEL ADMIN & MANAGER) ===
// =====================================================================
Route::prefix('admin')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('admin.dashboard');
    Route::view('/employees', 'admin.employees.index')->name('admin.employees.index');
    Route::get('/employees/{id}', fn ($id) => view('admin.employees.show', ['id' => $id]))->name('admin.employees.show');
    Route::view('/settings/location', 'admin.settings.location')->name('admin.settings.location');
    Route::view('/settings/hours', 'admin.settings.hours')->name('admin.settings.hours');
    Route::view('/leaves', 'admin.leaves.index')->name('admin.leaves.index');
    Route::view('/reports', 'admin.reports.index')->name('admin.reports.index');
    Route::view('/profile', 'admin.profile')->name('admin.profile');
});