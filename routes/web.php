<?php

// use App\Http\Controllers\ProfileController;
// use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return redirect()->route('login');
// })->name('home');

// Route::inertia('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Route::get('/dashboard', function () {
//     return view('patient.index');
// })->middleware(['auth', 'verified'])->name('dashboard');

// require __DIR__.'/auth.php';
// require __DIR__.'/settings.php';

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Doctor\DoctorController;
use App\Http\Controllers\Patient\PatientController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('frontend.index');
});

// Patient only (doctors are redirected to /doctor/dashboard)
Route::get('/dashboard', function () {
    return view('patient.index');
})->middleware(['auth', 'verified', 'role:patient'])->name('dashboard');

Route::get('/patient/logout', [PatientController::class, 'PatientLogout'])->name('patient.logout');

// Doctor only (patients are redirected to /dashboard)
Route::middleware(['auth', 'verified', 'role:doctor'])->group(function () {
    Route::get('/doctor/dashboard', [DoctorController::class, 'DoctorDashboard'])->name('doctor.dashboard');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Admin dashboard
Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])
    ->name('admin.dashboard');

// Agent login
Route::get('/agent/login', [AdminController::class, 'AdminLogin'])
    ->name('agent.login');

// Agent dashboard
Route::get('/agent/dashboard', [AdminController::class, 'AdminDashboard'])
    ->name('agent.dashboard');

require __DIR__.'/auth.php';
