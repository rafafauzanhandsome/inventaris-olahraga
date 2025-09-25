<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\Dashboardcontroller;

Route::get('/', [HomeController::class, 'index']); // pake controller, bukan return view doang

Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/peminjaman/form/{id}', function ($id) {
    return view('peminjaman.form', compact('id'));
})->name('peminjaman.form');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/admin/peminjaman/{id}/{status}', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.updateStatus');

    Route::resource('alat', AlatController::class);
});

require __DIR__.'/auth.php';
