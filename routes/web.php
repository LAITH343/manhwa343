<?php

use App\Http\Controllers\ManhwaController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\UserDataController;
use App\Http\Controllers\PrivateContentController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'login'])->name('login');

Route::post('/verify', [LoginController::class, 'verify']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::prefix('/api')->group(function () {
        Route::get('/manhwa', [ManhwaController::class, 'index']);
        Route::get('/manhwa/{manhwa}/chapters', [ManhwaController::class, 'chapters']);
        Route::get('/content/{manhwa}/banner', [PrivateContentController::class, 'getManhwaBanner']);
        Route::get('/content/{manhwa}/{chapter}/{image}', [PrivateContentController::class, 'getImage']);
        Route::get('/manhwa/{manhwa}/{chapters}/info', [ReaderController::class, 'content']);
        Route::post('/manhwa/{id}/{chapter}/completed', [HistoryController::class, 'completed']);
        Route::get('/user-data', [UserDataController::class, 'getUserData']);
        Route::post('/favorites', [FavoritesController::class, 'createOrDestroy']);
    });

    Route::get('/admin/login', function () {
        return redirect('/admin');
    })->name('filament.admin.auth.login');

    Route::get('/{manhwa}', [ManhwaController::class, 'show'])->name('manhwa');
    Route::get('/{manhwa}/{chapter}', [ReaderController::class, 'index'])->name('reader');
});