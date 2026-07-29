<?php

use App\Http\Controllers\PdfController;
use App\Http\Controllers\PortailAuthController;
use App\Http\Controllers\PortailController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// PDF exports (protégés par auth admin)
Route::middleware(['auth'])->prefix('pdf')->name('pdf.')->group(function () {
    Route::get('/producteur/{producteur}', [PdfController::class, 'ficheProducteur'])->name('fiche-producteur');
    Route::get('/producteurs', [PdfController::class, 'listeProducteurs'])->name('liste-producteurs');
    Route::get('/rapport-production', [PdfController::class, 'rapportProduction'])->name('rapport-production');
    Route::get('/rapport-financier', [PdfController::class, 'rapportFinancier'])->name('rapport-financier');
});

// Portail producteur
Route::get('/portail/login', [PortailAuthController::class, 'showLogin'])->name('portail.login');
Route::post('/portail/login', [PortailAuthController::class, 'login'])->name('portail.login.post');

Route::middleware(['auth'])->prefix('portail')->name('portail.')->group(function () {
    Route::post('/logout', [PortailAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [PortailController::class, 'dashboard'])->name('dashboard');
    Route::get('/parcelles', [PortailController::class, 'parcelles'])->name('parcelles');
    Route::get('/distributions', [PortailController::class, 'distributions'])->name('distributions');
    Route::get('/profil', [PortailController::class, 'profil'])->name('profil');
});
