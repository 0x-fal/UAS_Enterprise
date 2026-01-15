<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page (default)
Route::get('/', function () {
    // Redirect ke dashboard jika sudah login
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Forgot Password routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'sendOTP'])->name('forgot-password.send');
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOTP'])->name('verify-otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOTP'])->name('verify-otp.verify');
    Route::get('/resend-otp', [AuthController::class, 'resendOTP'])->name('resend-otp');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('reset-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password.update');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes (Dashboard)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // API Endpoints for Charts (optional - untuk load data dinamis)
    Route::get('/api/daily-report', [DashboardController::class, 'getDailyReport'])->name('api.daily-report');
    Route::get('/api/weekly-report', [DashboardController::class, 'getWeeklyReport'])->name('api.weekly-report');
    Route::get('/api/monthly-report', [DashboardController::class, 'getMonthlyReport'])->name('api.monthly-report');
    Route::get('/api/sleep-time-report', [DashboardController::class, 'getSleepTimeReport'])->name('api.sleep-time-report');
    Route::get('/api/stats', [DashboardController::class, 'getStats'])->name('api.stats');
    
    // Jurnal (placeholder)
    Route::get('/jurnal', function () {
        return view('jurnal');
    })->name('jurnal');
    
    // Report (placeholder)
    Route::get('/report', function () {
        return view('report');
    })->name('report');
    
    // Database User (placeholder)
    Route::get('/database-user', function () {
        return view('database-user');
    })->name('database-user');
});

// Admin Routes
Route::middleware('auth:api')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// Test JWT Route
Route::get('/test-jwt', function () {
    return view('test-jwt');
});