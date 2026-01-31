<?php

use App\Http\Controllers\KreditController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KreditController::class, 'index']);
Route::match(['get', 'post'], '/hitung', [KreditController::class, 'hitung'])->name('kredit.hitung');
Route::get('/export-pdf', [KreditController::class, 'exportPdf'])->name('kredit.pdf');