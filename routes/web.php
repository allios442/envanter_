<?php

use App\Http\Controllers\AyarlarController;
use App\Http\Controllers\CihazController;
use App\Http\Controllers\DepartmanController;
use App\Http\Controllers\KisiController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cihaz');

// Cihaz CRUD
Route::resource('cihaz', CihazController::class)->parameters(['cihaz' => 'cihaz']);

Route::get('/ayarlar', [AyarlarController::class, 'index'])->name('ayarlar.index');
Route::post('/ayarlar/veritabani/disari-aktar', [AyarlarController::class, 'export'])->name('ayarlar.export');
Route::post('/ayarlar/veritabani/ice-aktar', [AyarlarController::class, 'import'])->name('ayarlar.import');
Route::get('/ayarlar/veritabani/onceki-yedek', [AyarlarController::class, 'downloadLatestBackup'])
    ->name('ayarlar.backup');

// Departman seçilmezse tüm kullanıcılar gösterilir.
Route::get('/departman/{departman?}', [DepartmanController::class, 'goster'])->name('departman.goster');

// Kişi işlemleri
Route::post('/departman/{departman}/kisi', [KisiController::class, 'store'])->name('kisi.store');
Route::post('/kisi', [KisiController::class, 'store'])->name('kisi.store_all');
Route::put('/kisi/{kisi}', [KisiController::class, 'update'])->name('kisi.update');
Route::delete('/kisi/{kisi}', [KisiController::class, 'destroy'])->name('kisi.destroy');
