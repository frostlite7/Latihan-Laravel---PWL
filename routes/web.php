<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaMatakuliahController;

Route::get('/', function () {
    return view('index');
});

Route::resource('/mahasiswa', MahasiswaController::class);
Route::resource('/matakuliah', MataKuliahController::class);
Route::resource('/dosen', DosenController::class);

Route::get('/mahasiswa/{id}/ambil-matakuliah', [MahasiswaMatakuliahController::class, 'create'])->name('mahasiswa.ambil-matakuliah.create'); 
Route::post('/mahasiswa/{id}/ambil-matakuliah', [MahasiswaMatakuliahController::class, 'store'])->name('mahasiswa.ambil-matakuliah.store'); 