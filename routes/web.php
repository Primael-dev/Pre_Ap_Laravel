<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

// Redirect root to login
Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Routes protégées
Route::middleware(['auth', 'nocache'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Attendance
    Route::get('/attendance/point', [AttendanceController::class, 'point'])->name('attendance.point');
    Route::post('/attendance/point', [AttendanceController::class, 'processPoint'])->name('attendance.process');
    Route::get('/attendance/location', [AttendanceController::class, 'location'])->name('attendance.location');
    Route::post('/attendance/location', [AttendanceController::class, 'updateLocation'])->name('attendance.location.update');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{pk}', [UserController::class, 'destroy'])->name('users.delete');
    Route::post('/users/{pk}/promote', [UserController::class, 'promote'])->name('users.promote');

    // Pending
    Route::get('/users/pending', [UserController::class, 'pending'])->name('users.pending');
    Route::post('/users/{pk}/approve', [UserController::class, 'approve'])->name('users.approve');

});