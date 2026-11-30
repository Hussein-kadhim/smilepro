<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AfsprakenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PlanningController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', HomeController::class)->name('home');

// Agendaoverzicht
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agendaoverzicht', [AgendaController::class, 'index']);

// Planningsoverzicht
Route::get('/planning', [PlanningController::class, 'index'])->name('planning.index');
Route::get('/planningsoverzicht', [PlanningController::class, 'index']);
Route::post('/planning/{id}/bevestigen', [PlanningController::class, 'bevestigen'])->whereNumber('id')->name('planning.bevestigen');

// Dossieroverzicht
Route::get('/dossier', [DossierController::class, 'index'])->name('dossier.index');
Route::get('/dossiers', [DossierController::class, 'index']);
Route::get('/dossieroverzicht', [DossierController::class, 'index']);

// Patiëntenoverzicht
Route::get('/patienten', [PatientController::class, 'index'])->name('patient.index');
Route::get('/patient', [PatientController::class, 'index']);
Route::get('/patientenoverzicht', [PatientController::class, 'index']);

// Behandelingen & Facturen (routes in navbar)
Route::get('/behandelingen', [AgendaController::class, 'index'])->name('behandeling.index');
Route::get('/facturen', [AgendaController::class, 'index'])->name('factuur.index');

// Inloggen & Uitloggen
Route::get('/praktijk/login', [AuthController::class, 'showLogin'])->name('practice.login');
Route::post('/praktijk/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/praktijk/logout', [AuthController::class, 'logout'])->name('practice.logout');

Route::get('/dashboard', DashboardController::class)->name('dashboard');

require __DIR__.'/settings.php';

Route::get('/mijn-afspraken', AfsprakenController::class)->name('afspraken.index');
