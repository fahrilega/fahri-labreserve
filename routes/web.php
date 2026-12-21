<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AuthController;

// Halaman Awal / Guest
Route::get('/', function () {
    return view('guest.home');
})->name('home');
Route::get('/contact', function () {
    return view('guest.contact');
})->name('contact');

// Authentication (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Login With Google
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Khusus Role: Admin
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/dashboard', [LabController::class, 'dashboard'])->name('admin.dashboard');
    Route::delete('/lab-images/{image}', [LabController::class, 'destroyImage'])->name('labs.images.destroy');
    Route::resource('labs', LabController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::patch('/peminjaman/{id}/status', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.updateStatus');
});

// Halaman Khusus Role: User (Mahasiswa / Peminjam)
Route::middleware(['auth', 'role:User'])->group(function () {
    Route::get('/guest/peminjaman', [PeminjamanController::class, 'guestIndex'])->name('guest.peminjaman');
    Route::post('/guest/peminjaman', [PeminjamanController::class, 'store'])->name('guest.peminjaman.store');
    Route::get('/guest/users', [UserController::class, 'guestIndex'])->name('guest.users');
});


// Halaman Profil User (Untuk Semua Role yang Login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});
