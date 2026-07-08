<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

    Route::get('/poli', [App\Http\Controllers\PoliController::class, 'index'])->name('poli.index');
    Route::get('/poli/{poli}/edit', [App\Http\Controllers\PoliController::class, 'edit'])->name('poli.edit');
    Route::get('/poli/create', [App\Http\Controllers\PoliController::class, 'create'])->name('poli.create');
    Route::post('/poli', [App\Http\Controllers\PoliController::class, 'store'])->name('poli.store');
    Route::put('/poli/{poli}', [App\Http\Controllers\PoliController::class, 'update'])->name('poli.update');
    Route::delete('/poli/{poli}', [App\Http\Controllers\PoliController::class, 'destroy'])->name('poli.destroy');

    Route::get('/dokter', [App\Http\Controllers\DokterController::class, 'index'])->name('dokter.index');
    Route::get('/dokter/{dokter}/edit', [App\Http\Controllers\DokterController::class, 'edit'])->name('dokter.edit');
    Route::get('/dokter/create', [App\Http\Controllers\DokterController::class, 'create'])->name('dokter.create');
    Route::post('/dokter', [App\Http\Controllers\DokterController::class, 'store'])->name('dokter.store');
    Route::put('/dokter/{dokter}', [App\Http\Controllers\DokterController::class, 'update'])->name('dokter.update');
    Route::delete('/dokter/{dokter}', [App\Http\Controllers\DokterController::class, 'destroy'])->name('dokter.destroy');

    Route::get('/pasien', [App\Http\Controllers\PasienController::class, 'index'])->name('pasien.index');
    Route::get('/pasien/{pasien}/edit', [App\Http\Controllers\PasienController::class, 'edit'])->name('pasien.edit');
    Route::get('/pasien/create', [App\Http\Controllers\PasienController::class, 'create'])->name('pasien.create');
    Route::post('/pasien', [App\Http\Controllers\PasienController::class, 'store'])->name('pasien.store');
    Route::put('/pasien/{pasien}', [App\Http\Controllers\PasienController::class, 'update'])->name('pasien.update');
    Route::delete('/pasien/{pasien}', [App\Http\Controllers\PasienController::class, 'destroy'])->name('pasien.destroy');

    Route::get('/berobat', [App\Http\Controllers\BerobatController::class, 'index'])->name('berobat.index');
    Route::get('/berobat/{berobat}/edit', [App\Http\Controllers\BerobatController::class, 'edit'])->name('berobat.edit');
    Route::get('/berobat/create', [App\Http\Controllers\BerobatController::class, 'create'])->name('berobat.create');
    Route::post('/berobat', [App\Http\Controllers\BerobatController::class, 'store'])->name('berobat.store');
    Route::put('/berobat/{berobat}', [App\Http\Controllers\BerobatController::class, 'update'])->name('berobat.update');
    Route::delete('/berobat/{berobat}', [App\Http\Controllers\BerobatController::class, 'destroy'])->name('berobat.destroy');
});

require __DIR__.'/auth.php';
