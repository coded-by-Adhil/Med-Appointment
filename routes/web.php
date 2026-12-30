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
use App\Http\Controllers\BookingAttachmentController;
use App\Http\Controllers\Doctor\DoctorAppointmentController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Patient\PatientBookingController;
use App\Http\Controllers\Doctor\DoctorController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Patient\PatientController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SpecialityController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index']); 

Route::get('/doctor/details/{id}', [HomeController::class, 'DoctorDetails'])->whereNumber('id')->name('doctor.details');

// Booking: only a logged-in patient. Guests go to the login page and come back afterwards.
Route::middleware(['auth', 'verified', 'role:patient'])->group(function () {
    Route::get('/doctor/booking/{id}/{step?}', [BookingController::class, 'show'])
        ->where(['id' => '[0-9]+', 'step' => '[1-5]'])->name('doctor.booking');
    Route::post('/doctor/booking/{id}/{step}', [BookingController::class, 'store'])
        ->where(['id' => '[0-9]+', 'step' => '[1-5]'])->middleware('throttle:30,1')->name('doctor.booking.store');

    Route::get('/patient/bookings', [PatientBookingController::class, 'index'])->name('patient.bookings');
    Route::get('/patient/bookings/{booking}', [PatientBookingController::class, 'show'])->name('patient.bookings.show');
    Route::get('/patient/bookings/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('patient.bookings.confirmation');
});

Route::get('/patient/invoices', [PatientController::class, 'PatientInvoices'])->name('patient.invoices');


Route::get('/bookings/{booking}/attachment', BookingAttachmentController::class)
    ->middleware('auth')->name('bookings.attachment');

// Patient only (doctors are redirected to /doctor/dashboard)
Route::get('/dashboard', [PatientBookingController::class, 'dashboard'])
    ->middleware(['auth', 'verified', 'role:patient'])->name('dashboard');

Route::get('/patient/logout', [PatientController::class, 'PatientLogout'])->name('patient.logout');

// Doctor only (patients are redirected to /dashboard)
Route::middleware(['auth', 'verified', 'role:doctor'])->group(function () {
    Route::get('/doctor/dashboard', [DoctorController::class, 'DoctorDashboard'])->name('doctor.dashboard');

    Route::get('/doctor/appointments', [DoctorAppointmentController::class, 'index'])->name('doctor.appointments');
    Route::get('/doctor/appointments/{booking}', [DoctorAppointmentController::class, 'show'])->name('doctor.appointments.show');
    Route::patch('/doctor/appointments/{booking}', [DoctorAppointmentController::class, 'update'])->name('doctor.appointments.update');

    Route::get('/doctor/profile', [DoctorController::class, 'DoctorProfile'])->name('doctor.profile');

    Route::post('/doctor/profile', [DoctorController::class, 'DoctorProfileUpdate'])->name('doctor.profile.update');

    Route::get('/doctor/experience', [DoctorController::class, 'DoctorExperience'])->name('doctor.experience');

    Route::post('/doctor/experience', [DoctorController::class, 'DoctorExperienceUpdate'])->name('doctor.experience.update');

    Route::get('/doctor/education', [DoctorController::class, 'DoctorEducation'])->name('doctor.education');

    Route::post('/doctor/education', [DoctorController::class, 'DoctorEducationUpdate'])->name('doctor.education.update');

    Route::get('/doctor/clinics', [DoctorController::class, 'DoctorClinics'])->name('doctor.clinics');

    Route::post('/doctor/clinics', [DoctorController::class, 'DoctorClinicsUpdate'])->name('doctor.clinics.update');

    Route::get('/doctor/hours', [DoctorController::class, 'DoctorHours'])->name('doctor.hours');

    Route::post('/doctor/hours', [DoctorController::class, 'DoctorHoursUpdate'])->name('doctor.hours.update');

    Route::get('/specialities/services', [DoctorController::class, 'SpecialitiesServices'])->name('specialities.services');

    Route::post('/specialities/services', [DoctorController::class, 'SpecialitiesServicesUpdate'])->name('specialities.services.update');

    Route::get('/doctor/change/password', [DoctorController::class, 'DoctorChangePassword'])->name('doctor.change.password');

    // Limited to 6 tries a minute, so the old password cannot be guessed over and over.
    Route::post('/doctor/change/password', [DoctorController::class, 'DoctorPasswordUpdate'])
        ->middleware('throttle:6,1')
        ->name('doctor.change.password.update');
});
// End Doctor Group Middleware


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ---------------------------------------------------------------------
// Admin side (admin guard + admins table; patients/doctors can't get in)
// ---------------------------------------------------------------------

// Agent (admin) login
Route::get('/agent/login', [AdminController::class, 'AdminLogin'])
    ->name('agent.login');

Route::post('/agent/login', [AdminController::class, 'AdminLoginSubmit'])
    ->middleware('throttle:10,1')
    ->name('agent.login.submit');





// Admin-only pages
Route::middleware(['admin'])->group(function () {
    
    // Agent dashboard
    Route::get('/agent/dashboard', [AdminController::class, 'AdminDashboard'])
        ->name('agent.dashboard');

     Route::get('/agent/spcialities', [SpecialityController::class, 'index'])->name('agent.spcialities');

    Route::post('/agent/spcialities', [SpecialityController::class, 'store'])->name('agent.spcialities.store');
    
    Route::put('/agent/spcialities/{id}', [SpecialityController::class, 'update'])->name('agent.spcialities.update');
    
    Route::delete('/agent/spcialities/{id}', [SpecialityController::class, 'destroy'])->name('agent.spcialities.destroy');




    // Admin dashboard (same page, kept for the existing route name)
    Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])
        ->name('admin.dashboard');

    Route::post('/agent/logout', [AdminController::class, 'AdminLogout'])
        ->name('agent.logout');
});

Route::middleware(['auth', 'verified', 'role:patient'])->group(function () {

    Route::get('/patient/setting', [PatientController::class, 'PatientSetting'])->name('patient.setting');

    Route::post('/patient/setting', [PatientController::class, 'PatientSettingUpdate'])->name('patient.setting.update');

    Route::get('/patient/change/password', [PatientController::class, 'PatientChangePassword'])->name('patient.change.password');

    // Limited to 6 tries a minute, so the current password cannot be guessed over and over.
    Route::post('/patient/change/password', [PatientController::class, 'PatientPasswordUpdate'])
        ->middleware('throttle:6,1')
        ->name('patient.change.password.update');

  });
/// End Patient Group Middleware



require __DIR__.'/auth.php';
