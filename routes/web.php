<?php

use App\Http\Controllers\PrivacyController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

// #1809 AVG, privacyregels en rechten (patiënt)
Route::middleware(['auth', 'verified', 'rol:Patient'])->group(function () {
    Route::get('privacy', [PrivacyController::class, 'index'])->name('privacy.index');
});

require __DIR__.'/settings.php';
