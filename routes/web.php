<?php

use App\Http\Controllers\CihazController;
use App\Http\Controllers\DepartmanController;
use App\Http\Controllers\KisiController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cihaz');

// Cihaz CRUD
Route::resource('cihaz', CihazController::class)->parameters(['cihaz' => 'cihaz']);

// Departman sekmeleri (id verilmezse ilk departman açılır)
Route::get('/departman/{departman?}', [DepartmanController::class, 'goster'])->name('departman.goster');

// Kişi işlemleri
Route::post('/departman/{departman}/kisi', [KisiController::class, 'store'])->name('kisi.store');
Route::put('/kisi/{kisi}', [KisiController::class, 'update'])->name('kisi.update');
Route::delete('/kisi/{kisi}', [KisiController::class, 'destroy'])->name('kisi.destroy');