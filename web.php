<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PemeriksaanController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| ROUTE PEMERIKSAAN KESEHATAN (ELOQUENT)
|--------------------------------------------------------------------------
*/

// halaman utama pemeriksaan (default lansia pertama)
Route::get('/pemeriksaan', [PemeriksaanController::class, 'index']);

// pilih lansia (klik tombol "Pilih")
Route::get('/pemeriksaan/{id}', [PemeriksaanController::class, 'pilih'])
    ->whereNumber('id');

// simpan hasil pemeriksaan
Route::post('/pemeriksaan', [PemeriksaanController::class, 'store']);

/*
|--------------------------------------------------------------------------
| ROUTE PEMERIKSAAN KESEHATAN (QUERY BUILDER)
|--------------------------------------------------------------------------
*/

// tampil data versi query builder (bukti tugas)
Route::get('/pemeriksaan-qb', [PemeriksaanController::class, 'indexQB']);

// 🔥 UPDATE KUNJUNGAN TERAKHIR (QUERY BUILDER) — FITUR KE-3
Route::get('/kunjungan-qb/{id}', [PemeriksaanController::class, 'updateKunjunganQB'])
    ->whereNumber('id');