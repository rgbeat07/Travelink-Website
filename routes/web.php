<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\SouvenirController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');

Route::get('/katalog-suvenir', [PageController::class, 'katalogSuvenir'])->name('katalog-suvenir');

Route::middleware('guest')->prefix('admin-login')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/', [AuthController::class, 'login'])->middleware('throttle:admin-login')->name('admin.login.submit');
});

Route::middleware('auth')->prefix('admin-panel')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.portfolio.index');
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('souvenir', SouvenirController::class)->except(['show']);
    Route::resource('portfolio', PortfolioController::class)->except(['show']);
});
