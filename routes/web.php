<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AyarlarController;
use App\Http\Controllers\CihazController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmanController;
use App\Http\Controllers\KisiController;
use App\Http\Controllers\RevizyonController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/giris', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/admin/giris', [AdminAuthController::class, 'store'])
        ->middleware('throttle:admin-login')
        ->name('login.store');
});

Route::middleware('auth:admin')->group(function () {
    Route::post('/admin/cikis', [AdminAuthController::class, 'destroy'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('anasayfa');

    Route::get('/revizyonlar', [RevizyonController::class, 'index'])->name('revizyonlar.index');

    Route::get('/cihaz/ara', [CihazController::class, 'ara'])->name('cihaz.ara');

    Route::get('/cihaz/{cihaz}/degisiklik/{tarih}', [CihazController::class, 'degisiklik'])
        ->where('tarih', '\d{4}-\d{2}-\d{2}')
        ->name('cihaz.degisiklik');

    Route::resource('cihaz', CihazController::class)->parameters(['cihaz' => 'cihaz']);

    Route::get('/ayarlar', [AyarlarController::class, 'index'])->name('ayarlar.index');
    Route::post('/ayarlar/veritabani/disari-aktar', [AyarlarController::class, 'export'])->name('ayarlar.export');
    Route::post('/ayarlar/veritabani/ice-aktar', [AyarlarController::class, 'import'])->name('ayarlar.import');
    Route::get('/ayarlar/veritabani/onceki-yedek', [AyarlarController::class, 'downloadLatestBackup'])
        ->name('ayarlar.backup');

    Route::get('/departman/{departman?}', [DepartmanController::class, 'goster'])->name('departman.goster');

    Route::post('/departman/{departman}/kisi', [KisiController::class, 'store'])->name('kisi.store');
    Route::post('/kisi', [KisiController::class, 'store'])->name('kisi.store_all');
    Route::put('/kisi/{kisi}', [KisiController::class, 'update'])->name('kisi.update');
    Route::delete('/kisi/{kisi}', [KisiController::class, 'destroy'])->name('kisi.destroy');
});
