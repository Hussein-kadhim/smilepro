<?php

use App\Http\Controllers\AfsprakenController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\BehandelingController;
use App\Http\Controllers\BeoordelingController;
use App\Http\Controllers\BeschikbaarheidController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\FactuurController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MeldingEnTipController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\PrivacyController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Home (publiek)
Route::get('/', HomeController::class)->name('home');

// Oude praktijk-login doorverwijzen naar de standaard Laravel/Fortify-login.
Route::redirect('/praktijk/login', '/login')->name('practice.login');

$medewerkerRollen = implode(',', User::MEDEWERKER_ROLLEN);

Route::middleware(['auth', 'verified'])->group(function () use ($medewerkerRollen) {
    // Dashboard: patiënt én medewerker
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Praktijkoverzichten: alleen medewerkers
    Route::middleware('rol:'.$medewerkerRollen)->group(function () {
        Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
        Route::get('/agendaoverzicht', [AgendaController::class, 'index']);

        Route::get('/planning', [PlanningController::class, 'index'])->name('planning.index');
        Route::get('/planningsoverzicht', [PlanningController::class, 'index']);
        Route::post('/planning/{id}/bevestigen', [PlanningController::class, 'bevestigen'])->whereNumber('id')->name('planning.bevestigen');

        Route::get('/beschikbaarheid', [BeschikbaarheidController::class, 'index'])->name('beschikbaarheid.index');
        Route::get('/beschikbaarheidoverzicht', [BeschikbaarheidController::class, 'index']);

        Route::middleware('rol:Tandarts,Mondhygienist,Praktijkmanager')->group(function () {
            Route::get('/beschikbaarheid/toevoegen', [BeschikbaarheidController::class, 'create'])->name('beschikbaarheid.create');
            Route::post('/beschikbaarheid/toevoegen', [BeschikbaarheidController::class, 'store'])->name('beschikbaarheid.store');

            Route::get('/behandeling/toevoegen', [BehandelingController::class, 'create'])->name('behandeling.create');
            Route::post('/behandeling/toevoegen', [BehandelingController::class, 'store'])->name('behandeling.store');
            Route::get('/dossier/behandeling/toevoegen', [BehandelingController::class, 'create']);
        });

        Route::get('/dossier', [DossierController::class, 'index'])->name('dossier.index');
        Route::get('/dossiers', [DossierController::class, 'index']);
        Route::get('/dossieroverzicht', [DossierController::class, 'index']);

        Route::get('/patienten', [PatientController::class, 'index'])->name('patient.index');
        Route::get('/patient', [PatientController::class, 'index']);
        Route::get('/patientenoverzicht', [PatientController::class, 'index']);
        Route::get('/patienten/{id}', [PatientController::class, 'show'])->whereNumber('id')->name('patient.show');

        Route::get('/behandelingen', [AgendaController::class, 'index'])->name('behandeling.index');
        Route::get('/facturen', [FactuurController::class, 'index'])->name('factuur.index');
        Route::get('/facturenoverzicht', [FactuurController::class, 'index']);
        Route::get('/facturen/{id}/download', [FactuurController::class, 'download'])->whereNumber('id')->name('factuur.download');

        Route::get('beoordelingen', [BeoordelingController::class, 'index'])->name('beoordelingen.index');
    });

    // Patiënt-pagina's
    Route::middleware('rol:Patient')->group(function () {
        Route::get('/mijn-afspraken', AfsprakenController::class)->name('afspraken.index');
        Route::get('privacy', [PrivacyController::class, 'index'])->name('privacy.index');
        Route::get('meldingen', [MeldingEnTipController::class, 'index'])->name('meldingen.index');
        Route::post('meldingen/{melding}/gelezen', [MeldingEnTipController::class, 'markeerGelezen'])->name('meldingen.gelezen');
    });
});

require __DIR__.'/settings.php';
