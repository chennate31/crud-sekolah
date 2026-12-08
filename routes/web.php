<?php

use Illuminate\Support\Facades\Route;

Route::get('/jadwal', function () {
    return view('jadwal');
});

Route::get('/nilai', function () {
    return view('nilai');
});

Route::get('/absensi', function () {
    return view('absensi');
});

Route::get('/siswa', function () {
    $siswa = [
        'Andi',
        'Budi',
        'Citra',
        'Dewi',
        'Eko'
    ];

    return view('siswa', compact('siswa'));
});

use App\Http\Controllers\GuruController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\MapelController;

Route::resource('guru', GuruController::class);
Route::resource('jurusan', JurusanController::class);
Route::resource('kelas', KelasController::class);
Route::resource('siswa', SiswaController::class);
Route::resource('mapel', MapelController::class);