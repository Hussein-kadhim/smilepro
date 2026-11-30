<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [AgendaController::class, 'index'])->name('home');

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

// Behandelingen & Facturen (routes in navbar)
Route::get('/behandelingen', [AgendaController::class, 'index'])->name('behandeling.index');
Route::get('/facturen', [AgendaController::class, 'index'])->name('factuur.index');

// Inloggen & Uitloggen
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
