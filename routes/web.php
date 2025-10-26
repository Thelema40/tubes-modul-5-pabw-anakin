<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuatLaporanController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/form', [BuatLaporanController::class, 'form']);
Route::post('/simpan', [BuatLaporanController::class, 'simpan'])->name('simpan');
Route::get('/data-laporan', [BuatLaporanController::class, 'data']);

Route::get('/', fn() => view('home'));
Route::get('/login', fn() => view('login'));
Route::get('/register', fn() => view('register'));
Route::get('/buatlaporan', fn() => view('buatlaporan'));
Route::get('/datalaporan', fn() => view('datalaporan'));
Route::get('/notifikasi', fn() => view('notifikasi'));
Route::get('/rasiopelaporan', fn() => view('rasiopelaporan'));
Route::get('/laporansaya', [BuatLaporanController::class, 'index'])->name('laporansaya');
Route::get('/kotaktinjauan', fn() => view('kotaktinjauan'));
