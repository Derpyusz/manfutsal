<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;

// Guest routes (login/register)
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    
    // Register (only for customers)
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

// Logout (authenticated users)
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')
    ->middleware('auth');

// Customer routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    
    // Cari Lapangan
    Route::get('/lapangan', [CustomerController::class, 'lapanganIndex'])->name('lapangan.index');
    
    // Booking
    Route::get('/booking', [CustomerController::class, 'bookingIndex'])->name('booking.index');
    Route::get('/booking/create', function () {
        return view('customer.booking.create');
    })->name('booking.create');
    Route::post('/booking', function () {
        // Will be implemented
    })->name('booking.store');
    Route::get('/booking/{id}', function () {
        return view('customer.booking.show');
    })->name('booking.show');
    
    // Activity Log
    Route::get('/activity', [CustomerController::class, 'activityIndex'])->name('activity.index');
});

// Manager routes
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');
    
    // Konfirmasi Booking
    Route::get('/booking', [ManagerController::class, 'bookingIndex'])->name('booking.index');
    Route::post('/booking/{id}/confirm', function () {
        // Will be implemented
    })->name('booking.confirm');
    Route::post('/booking/{id}/reject', function () {
        // Will be implemented
    })->name('booking.reject');
    Route::post('/booking/{id}/complete', function () {
        // Will be implemented
    })->name('booking.complete');
    
    // Keuangan
    Route::get('/keuangan', [ManagerController::class, 'keuanganIndex'])->name('keuangan.index');
    
    // Activity Log
    Route::get('/activity', [ManagerController::class, 'activityIndex'])->name('activity.index');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users CRUD
    Route::get('/user', [AdminController::class, 'userIndex'])->name('user.index');
    Route::get('/user/create', function () {
        return view('admin.user.create');
    })->name('user.create');
    Route::post('/user', function () {
        // Will be implemented
    })->name('user.store');
    Route::get('/user/{id}/edit', function () {
        return view('admin.user.edit');
    })->name('user.edit');
    Route::put('/user/{id}', function () {
        // Will be implemented
    })->name('user.update');
    Route::delete('/user/{id}', function () {
        // Will be implemented
    })->name('user.destroy');
    
    // Lapangan CRUD
    Route::get('/lapangan', [AdminController::class, 'lapanganIndex'])->name('lapangan.index');
    Route::get('/lapangan/create', function () {
        return view('admin.lapangan.create');
    })->name('lapangan.create');
    Route::post('/lapangan', function () {
        // Will be implemented
    })->name('lapangan.store');
    Route::get('/lapangan/{id}/edit', function () {
        return view('admin.lapangan.edit');
    })->name('lapangan.edit');
    Route::put('/lapangan/{id}', function () {
        // Will be implemented
    })->name('lapangan.update');
    Route::delete('/lapangan/{id}', function () {
        // Will be implemented
    })->name('lapangan.destroy');
    
    // All Bookings
    Route::get('/booking', [AdminController::class, 'bookingIndex'])->name('booking.index');
    Route::get('/booking/{id}', function () {
        return view('admin.booking.show');
    })->name('booking.show');
    
    // Keuangan
    Route::get('/keuangan', [AdminController::class, 'keuanganIndex'])->name('keuangan.index');
    
    // Activity Log
    Route::get('/activity', [AdminController::class, 'activityIndex'])->name('activity.index');
});

// SuperAdmin routes
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    
    // Hak Akses Management
    Route::get('/hak-akses', [SuperAdminController::class, 'hakAksesIndex'])->name('hak-akses.index');
    Route::post('/hak-akses/{id}/update-role', function () {
        // Will be implemented
    })->name('hak-akses.update-role');
    
    // Web Setting
    Route::get('/setting', [SuperAdminController::class, 'settingIndex'])->name('setting.index');
    Route::post('/setting', function () {
        // Will be implemented
    })->name('setting.update');
    
    // All Tables (inherit from admin routes)
    Route::get('/user', function () {
        return view('superadmin.user.index');
    })->name('user.index');
    Route::get('/lapangan', function () {
        return view('superadmin.lapangan.index');
    })->name('lapangan.index');
    Route::get('/booking', function () {
        return view('superadmin.booking.index');
    })->name('booking.index');
    Route::get('/keuangan', function () {
        return view('superadmin.keuangan.index');
    })->name('keuangan.index');
    
    // All Activity Logs
    Route::get('/activity', function () {
        return view('superadmin.activity.index');
    })->name('activity.index');
});

// Redirect root to login or dashboard based on auth status
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(getUserRolePrefix() . '.dashboard');
    }
    return redirect()->route('login');
})->name('home');
