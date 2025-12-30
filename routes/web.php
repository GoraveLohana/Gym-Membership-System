<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MembershipPlanController;
use App\Http\Controllers\Admin\MembershipController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\MembershipController as MemberMembershipController;
use App\Http\Controllers\Member\PaymentController as MemberPaymentController;
use App\Http\Controllers\Member\AttendanceController as MemberAttendanceController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes - Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showAdminLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'adminLogin']);
    Route::get('/register', [RegisterController::class, 'showAdminRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'adminRegister']);
});

// Authentication routes - Member
Route::prefix('member')->name('member.')->group(function () {
    Route::get('/login', [LoginController::class, 'showMemberLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'memberLogin']);
    Route::get('/register', [RegisterController::class, 'showMemberRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'memberRegister']);
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('membership-plans', MembershipPlanController::class);
    Route::resource('memberships', MembershipController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('users', UserController::class);
    Route::resource('attendances', AttendanceController::class);
});

// Member routes
Route::prefix('member')->name('member.')->middleware(['auth', 'member'])->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/memberships/plans', [MemberMembershipController::class, 'plans'])->name('memberships.plans');
    Route::resource('memberships', MemberMembershipController::class)->only(['index', 'show']);
    Route::resource('payments', MemberPaymentController::class)->only(['index', 'show']);
    
    Route::get('/attendances/check-in', [MemberAttendanceController::class, 'checkIn'])->name('attendances.check-in');
    Route::post('/attendances/check-in', [MemberAttendanceController::class, 'checkIn']);
    Route::get('/attendances/check-out', [MemberAttendanceController::class, 'checkOut'])->name('attendances.check-out');
    Route::post('/attendances/check-out', [MemberAttendanceController::class, 'checkOut']);
    Route::resource('attendances', MemberAttendanceController::class)->only(['index']);
});
