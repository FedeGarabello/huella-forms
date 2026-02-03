<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HuellaQuoteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/presupuesto', [HuellaQuoteController::class, 'create'])->name('presupuesto');
Route::post('/presupuesto/descargar', [HuellaQuoteController::class, 'download'])->name('presupuesto.descargar');
