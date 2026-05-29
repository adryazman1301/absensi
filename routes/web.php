<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;

Route::resource('siswa', SiswaController::class);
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
});
Route::get('/dashboard-siswa', function () {
    return view('dashboard-siswa');
})->middleware(['auth'])->name('dashboard.siswa');

Route::middleware('auth')->group(function () {

    Route::get('/absensi', [AbsensiController::class, 'index'])
        ->name('absensi.siswa');

    Route::post('/absensi', [AbsensiController::class, 'store'])
        ->name('absensi.store');

});

Route::get('/admin/absensi', [AbsensiController::class, 'admin'])
    ->middleware('auth')
    ->name('admin.absensi');

require __DIR__.'/auth.php';
