<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\crud_buku;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [crud_buku::class, 'index'])->name('dashboard');
    Route::post('/tambah', [crud_buku::class, 'store'])->name('tambah');  
    Route::get('/tambah', [crud_buku::class, 'create'])->name('simpan'); 
    Route::get('/edit/{id}', [crud_buku::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [crud_buku::class, 'update'])->name('update');
    Route::get('/dashboard/{id}', [crud_buku::class, 'destroy'])->name('delete');
});

require __DIR__.'/auth.php';
