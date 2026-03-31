<?php

use App\Http\Controllers\AlatTulisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\crud_buku;
use App\Http\Controllers\ControllerSenpi;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Buku
    Route::post('/tambah', [crud_buku::class, 'store'])->name('tambah');
    Route::get('/tambah', [crud_buku::class, 'create'])->name('simpan');
    Route::get('/edit/{id}', [crud_buku::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [crud_buku::class, 'update'])->name('update');
    Route::get('/buku/{id}', [crud_buku::class, 'destroy'])->name('delete');
    Route::get('/buku', [crud_buku::class, 'index'])->name('buku.index');

    // Alat Tulis
    Route::get('/alat_tulis', [AlatTulisController::class, 'index'])->name('alat_tulis.index');
    Route::get('/alat_tulis/create', [AlatTulisController::class, 'create'])->name('alat_tulis.create');
    Route::post('/alat_tulis', [AlatTulisController::class, 'store'])->name('alat_tulis.store');
    Route::get('/alat_tulis/{id}/edit', [AlatTulisController::class, 'edit'])->name('alat_tulis.edit');
    Route::put('/alat_tulis/{id}', [AlatTulisController::class, 'update'])->name('alat_tulis.update');
    Route::get('/alat_tulis/{id}', [AlatTulisController::class, 'destroy'])->name('alat_tulis.destroy');

    // Senjata Api
    Route::get('/senpi', [ControllerSenpi::class, 'index'])->name('senpi.index');
    Route::get('/senpi/create', [ControllerSenpi::class, 'create'])->name('senpi.form');
    Route::post('/senpi', [ControllerSenpi::class, 'store'])->name('senpi.store');
    Route::get('/senpi/{id}/edit', [ControllerSenpi::class, 'edit'])->name('senpi.edit');
    Route::put('/senpi/{id}', [ControllerSenpi::class, 'update'])->name('senpi.update');
    Route::get('/senpi/{id}', [ControllerSenpi::class, 'destroy'])->name('senpi.destroy');
});

require __DIR__.'/auth.php';
