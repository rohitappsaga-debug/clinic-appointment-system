<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\AdminDashboard;
use App\Livewire\AdminClinicsIndex;
use App\Livewire\ClinicDashboard;

// Root redirect
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', Login::class)->name('login')->middleware('guest');

// SUPER ADMIN ROUTES (/admin/*)
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('admin.dashboard');
    Route::get('/clinics', AdminClinicsIndex::class)->name('admin.clinics');
    Route::get('/subscriptions', function() { return 'Subscriptions Coming Soon'; })->name('admin.subscriptions');
    Route::get('/payments', \App\Livewire\AdminPaymentsIndex::class)->name('admin.payments');
    Route::get('/users', \App\Livewire\AdminUsersIndex::class)->name('admin.users');
    Route::get('/monitoring', \App\Livewire\AdminMonitoring::class)->name('admin.monitoring');
    Route::get('/reports', \App\Livewire\AdminReports::class)->name('admin.reports');
    Route::get('/settings', \App\Livewire\AdminSettings::class)->name('admin.settings');
});

// CLINIC ADMIN ROUTES (/clinic/*)
Route::prefix('clinic')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', ClinicDashboard::class)->name('clinic.dashboard');
    Route::get('/appointments', \App\Livewire\ClinicAppointments::class)->name('clinic.appointments');
    Route::get('/patients', \App\Livewire\ClinicPatients::class)->name('clinic.patients');
    Route::get('/doctors', \App\Livewire\ClinicDoctors::class)->name('clinic.doctors');
    Route::get('/staff', \App\Livewire\ClinicStaffIndex::class)->name('clinic.staff');
    Route::get('/queue', \App\Livewire\ClinicQueue::class)->name('clinic.queue');
    Route::get('/prescriptions', \App\Livewire\ClinicPrescriptions::class)->name('clinic.prescriptions');
    Route::get('/billing', \App\Livewire\ClinicBilling::class)->name('clinic.billing');
    Route::get('/reports', \App\Livewire\ClinicReports::class)->name('clinic.reports');
    Route::get('/notifications', \App\Livewire\ClinicNotifications::class)->name('clinic.notifications');
    Route::get('/settings', \App\Livewire\ClinicSettings::class)->name('clinic.settings');
});

// RECEPTIONIST ROUTES (/staff/*)
Route::prefix('staff')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', function() { return 'Receptionist Dashboard Coming Soon'; })->name('receptionist.dashboard');
});

// PATIENT ROUTES (/app/*)
Route::prefix('app')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', function() { return 'Patient Dashboard Coming Soon'; })->name('patient.dashboard');
});

// DOCTOR ROUTES (/doctor/*)
Route::prefix('doctor')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', \App\Livewire\DoctorDashboard::class)->name('doctor.dashboard');
    Route::get('/schedule', \App\Livewire\DoctorSchedule::class)->name('doctor.schedule');
    Route::get('/appointments', \App\Livewire\DoctorAppointments::class)->name('doctor.appointments');
    Route::get('/patients', \App\Livewire\DoctorPatients::class)->name('doctor.patients');
    Route::get('/prescriptions', \App\Livewire\DoctorPrescriptions::class)->name('doctor.prescriptions');
    Route::get('/queue', \App\Livewire\DoctorQueue::class)->name('doctor.queue');
    Route::get('/profile', \App\Livewire\DoctorProfile::class)->name('doctor.profile');
});

// SUPPORT ROUTES (/support/*)
Route::prefix('support')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', function() { return 'Support Dashboard Coming Soon'; })->name('support.dashboard');
});

// AUDITOR ROUTES (/auditor/*)
Route::prefix('auditor')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', function() { return 'Auditor Dashboard Coming Soon'; })->name('auditor.dashboard');
});

// Mock logout route for the layout
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');

// End of web routes
