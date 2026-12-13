<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WisataController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinasi/{wisata}', [HomeController::class, 'show'])->name('detail');


Route::prefix('admin')->name('admin.')->group(function () {


    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.process');
    });


    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('wisata/export-pdf', [WisataController::class, 'exportPdf'])->name('wisata.pdf');
        Route::resource('wisata', WisataController::class)
            ->parameters(['wisata' => 'wisata']); // cegah Laravel mengubah jadi "wisatum"
    });
});