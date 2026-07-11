<?php

use App\Http\Controllers\PatientAuthController;
use App\Livewire\Patient\Appointments;
use App\Livewire\Patient\CreateAppointment;
use App\Livewire\Patient\Dashboard;
use App\Livewire\Patient\VisitDetail;
use App\Livewire\Patient\VisitPrint;
use App\Livewire\Patient\Visits;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| Patient Authentication
|--------------------------------------------------------------------------
|
| Route untuk login, register, dan logout pasien.
| Register akan membuat data ke tabel users dan patients melalui
| PatientAuthController.
|
*/

Route::get('/patient/login', [PatientAuthController::class, 'showLogin'])
    ->name('patient.login');

Route::post('/patient/login', [PatientAuthController::class, 'login'])
    ->name('patient.login.submit');

Route::get('/patient/register', [PatientAuthController::class, 'showRegister'])
    ->name('patient.register');

Route::post('/patient/register', [PatientAuthController::class, 'register'])
    ->name('patient.register.submit');

Route::post('/patient/logout', [PatientAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('patient.logout');

/*
|--------------------------------------------------------------------------
| Patient Portal
|--------------------------------------------------------------------------
|
| Route halaman portal pasien.
| Validasi role pasien tetap diamankan dari masing-masing Livewire component.
|
*/

Route::middleware('auth')
    ->prefix('patient')
    ->name('patient.')
    ->group(function () {
        Route::get('/dashboard', Dashboard::class)
            ->name('dashboard');

        Route::get('/appointments', Appointments::class)
            ->name('appointments');

        Route::get('/appointments/create', CreateAppointment::class)
            ->name('appointments.create');

        Route::get('/visits', Visits::class)
            ->name('visits');

        Route::get('/visits/{visit}', VisitDetail::class)
            ->name('visits.show');

        Route::get('/visits/{visit}/print', VisitPrint::class)
            ->name('visits.print');
    });