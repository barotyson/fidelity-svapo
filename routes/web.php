<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FidelityController;

Route::get('/', [FidelityController::class, 'index'])->name('home');

Route::post('/clienti/store', [FidelityController::class, 'storeCliente'])->name('clienti.store');

// Rotte future (le aggiungiamo dopo)
Route::get('/cliente/{id}', [FidelityController::class, 'show'])->name('cliente.show');
Route::post('/acquisto', [FidelityController::class, 'registraAcquisto'])->name('acquisto.registra');
Route::post('/redeem', [FidelityController::class, 'redeemPunti'])->name('redeem');
Route::delete('/transazione/{id}', [FidelityController::class, 'cancellaTransazione'])->name('transazione.cancella');