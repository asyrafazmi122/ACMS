<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\PatientController;

// 1. Authentication
Route::get('/', function () { return redirect('/login'); });
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 2. Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // --- DASHBOARD ---
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');

    // --- PATIENT REGISTRATION & SEARCH ---
    Route::get('/patients', [PatientController::class, 'index'])->name('patient.index');
    Route::get('/patient/search', [PatientController::class, 'index'])->name('patient.search');
    Route::get('/patient/create', [PatientController::class, 'create'])->name('patient.create');
    Route::post('/patient/create', [PatientController::class, 'store'])->name('patient.store');

    // --- CONSULTATION & NEW PRESCRIPTIONS ---
    Route::get('/prescriptions', [PatientController::class, 'prescriptionIndex'])->name('patient.prescription.index');
    Route::get('/patient/consultation/{id}', [PatientController::class, 'consultation'])->name('patient.consultation');
    Route::post('/patient/consultation/{id}', [PatientController::class, 'storeConsultation'])->name('patient.consultation.store');

    // --- PATIENT PROFILE & HISTORY ---
    Route::get('/patients/{id}/details', [PatientController::class, 'showDetails'])->name('patient.details');
    Route::get('/patient/edit/{id}', [PatientController::class, 'edit'])->name('patient.edit');
    Route::put('/patient/update/{id}', [PatientController::class, 'update'])->name('patient.update');
    Route::delete('/patient/destroy/{id}', [PatientController::class, 'destroy'])->name('patient.destroy');

    // --- EDIT EXISTING MEDICAL RECORDS ---
    Route::get('/prescription/{id}/edit', [PatientController::class, 'editPrescription'])->name('prescription.edit');
    Route::put('/prescription/{id}', [PatientController::class, 'updatePrescription'])->name('prescription.update');

    // --- ADMIN & FINANCIAL ---
    Route::get('/admin/profit', [PatientController::class, 'financialReport'])->name('admin.profit');
    Route::get('/admin/register-staff', [StaffController::class, 'create'])->name('admin.register-staff');
    Route::post('/admin/register-staff', [StaffController::class, 'store'])->name('admin.staff.store');

    //print
    Route::get('/prescription/{id}/print-receipt', [PatientController::class, 'printReceipt'])->name('prescription.print_receipt');
    Route::get('/prescription/{id}/print-mc', [PatientController::class, 'printMC'])->name('prescription.print_mc');
    Route::get('/patient/{id}', [PatientController::class, 'show'])->name('patient.show');
    //staff
    Route::get('/admin/staff', [StaffController::class, 'index'])->name('admin.staff.index');
    Route::delete('/admin/staff/{id}', [StaffController::class, 'destroy'])->name('admin.staff.destroy');
    Route::get('/admin/staff/{id}/edit', [StaffController::class, 'edit'])->name('admin.staff.edit');
    Route::put('/admin/staff/{id}', [StaffController::class, 'update'])->name('admin.staff.update');
    
});