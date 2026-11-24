<?php

use App\Http\Controllers\MeldingEnTipController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

// #1762 Meldingen, behandeling en tips (patiënt)
Route::middleware(['auth', 'verified', 'rol:Patient'])->group(function () {
    Route::get('meldingen', [MeldingEnTipController::class, 'index'])->name('meldingen.index');
    Route::post('meldingen/{melding}/gelezen', [MeldingEnTipController::class, 'markeerGelezen'])->name('meldingen.gelezen');
});

require __DIR__.'/settings.php';
