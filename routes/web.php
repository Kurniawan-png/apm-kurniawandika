<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\KategoriPengaduanController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', [DashboardController::class ,'index']);
Route::resource('/masyarakat', MasyarakatController::class);
Route::resource('/pegawai', PegawaiController::class);
Route::resource('/kategori', KategoriPengaduanController::class);