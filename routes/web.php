<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AfsprakenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\FactuurController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', HomeController::class)->name('home');

// Agendaoverzicht
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agendaoverzicht', [AgendaController::class, 'index']);

// Dossieroverzicht
Route::get('/dossier', [DossierController::class, 'index'])->name('dossier.index');
Route::get('/dossiers', [DossierController::class, 'index']);
Route::get('/dossieroverzicht', [DossierController::class, 'index']);

// Patiëntenoverzicht
Route::get('/patienten', [PatientController::class, 'index'])->name('patient.index');
Route::get('/patient', [PatientController::class, 'index']);
Route::get('/patientenoverzicht', [PatientController::class, 'index']);

// Behandelingen & Facturen
Route::get('/behandelingen', [AgendaController::class, 'index'])->name('behandeling.index');
Route::get('/facturen', [FactuurController::class, 'index'])->name('factuur.index');
Route::get('/facturenoverzicht', [FactuurController::class, 'index']);
Route::get('/facturen/{id}/download', [FactuurController::class, 'download'])->whereNumber('id')->name('factuur.download');

// Inloggen & Uitloggen
Route::get('/praktijk/login', [AuthController::class, 'showLogin'])->name('practice.login');
Route::post('/praktijk/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/praktijk/logout', [AuthController::class, 'logout'])->name('practice.logout');

Route::get('/dashboard', DashboardController::class)->name('dashboard');

require __DIR__.'/settings.php';

Route::get('/mijn-afspraken', AfsprakenController::class)->name('afspraken.index');
