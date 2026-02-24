<?php

use App\Http\Controllers\KelasController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\BukuController;

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
    ->middleware('auth')
    ->name('mahasiswa.index');
    
Route::resource('kelas', KelasController::class);
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('matakuliah', MatakuliahController::class);
route::resource('koleksi', BukuController::class);


Route::get('mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'show'])->name('mahasiswa.krs');
Route::post('mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'pilihMatakuliah'])->name('mahasiswa.pilihMK');

// Menampilkan halaman KRS mahasiswa
Route::get('mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'show'])->name('mahasiswa.krs');

// Proses simpan pilihan matakuliah
Route::post('mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'pilihMatakuliah'])->name('mahasiswa.pilihMK');
Route::delete('/mahasiswa/{mahasiswa}/matakuliah/{matakuliah}', [MahasiswaController::class, 'hapusMK'])
    ->name('mahasiswa.hapusMK');


