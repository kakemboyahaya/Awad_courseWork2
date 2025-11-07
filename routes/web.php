<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorDetailsController;
use App\Http\Controllers\Auth\DoctorAuthController;
use App\Http\Controllers\DoctorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');
Route::get('/dashboard', function () {
    return view('auth.login'); // your dashboard view
})->middleware('auth')->name('dashboard');



Route::get('/', [App\Http\Controllers\IndexController::class, 'index']);
Route::get('/about', [App\Http\Controllers\IndexController::class, 'about']);
Route::get('/contact', [App\Http\Controllers\IndexController::class, 'contact']);
route::get('/edit', [App\Http\Controllers\IndexController::class, 'editView']);

// Admin login
Route::get('/admin/login', [AuthenticatedSessionController::class, 'createAdmin'])->name('admin.login');
Route::post('/admin/login', [AuthenticatedSessionController::class, 'storeAdmin']);
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'show_AdminDashboard'])->name('admin.dashboard');
    Route::get('/admin/doctor/{id}/edit', [AdminController::class, 'edit'])->name('admin.doctor.edit');
    Route::put('/admin/doctor/{id}', [AdminController::class, 'update'])->name('admin.doctor.update');
    Route::delete('/admin/doctor/{id}', [AdminController::class, 'destroy'])->name('admin.doctor.delete');
});
// Doctor routes
Route::get('/doctor/login', [AuthenticatedSessionController::class, 'createDoctor'])->name('doctor.login');
Route::post('/doctor/verify', [AuthenticatedSessionController::class, 'verifyDoctor']);
Route::post('/doctor/login', [AuthenticatedSessionController::class, 'storeDoctor']);

// Doctor authenticated routes
Route::middleware(['auth:doctor'])->group(function () {
    
    Route::put('/doctor/appointments/{id}', [App\Http\Controllers\DoctorController::class, 'updateAppointmentStatus'])->name('doctor.appointments.update');
});
// saving doctorsdata
Route::post('/doctorSave', [DoctorDetailsController::class, 'store'])->name('doctor.store');
Route::get('/doctor/setup-password', [DoctorAuthController::class, 'showSetupForm'])->name('doctor.setup');
Route::post('/doctor/setup-password', [DoctorAuthController::class, 'storePassword'])->name('doctor.storePassword');
Route::get('/doctor/setup-password', [DoctorAuthController::class, 'showSetupForm'])->name('doctor.setupPassword');
Route::post('/doctor/setup-password', [DoctorAuthController::class, 'handleAuth'])->name('doctor.handleAuth');
Route::get('/doctor/dashboard', [DoctorAuthController::class, 'dashboard'])->name('doctor.dashboard');
// Doctor Dashboard Routes
Route::prefix('doctor')->middleware(['auth:doctor'])->group(function() {
    // Route::get('/dashboard', [DoctorAuthController::class, 'dashboard'])->name('doctor.dashboard');
    Route::put('/appointments/{id}', [DoctorAuthController::class, 'updateAppointmentStatus'])->name('doctor.appointments.update');
    Route::delete('/appointments/{id}', [DoctorAuthController::class, 'deleteAppointment'])->name('doctor.appointments.delete');
});
Route::prefix('doctor')->group(function () {
    // Dashboard page for doctors
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');

    // Approve appointment
    Route::put('/appointments/{id}/update', [DoctorController::class, 'updateAppointmentStatus'])->name('doctor.update');

    // Delete appointment
    Route::delete('/appointments/{id}/delete', [DoctorController::class, 'deleteAppointment'])->name('doctor.delete');
});


// Appointments
Route::post('/appointments', [App\Http\Controllers\AppointmentController::class, 'store']);

// Appointment booking
Route::post('/appointments', [App\Http\Controllers\AppointmentController::class, 'store']);
// Patient login (default Breeze)


require __DIR__.'/auth.php';
