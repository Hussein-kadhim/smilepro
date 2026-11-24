<?php

use App\Http\Controllers\BeoordelingController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

// #1771 Beoordelingen en feedback (praktijkmedewerkers)
Route::middleware(['auth', 'verified', 'rol:'.implode(',', User::MEDEWERKER_ROLLEN)])->group(function () {
    Route::get('beoordelingen', [BeoordelingController::class, 'index'])->name('beoordelingen.index');
});

require __DIR__.'/settings.php';
