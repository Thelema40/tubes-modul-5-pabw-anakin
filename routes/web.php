<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', fn() => view('home'));
Route::get('/login', fn() => view('login'));
Route::get('/register', fn() => view('register'));
Route::get('/buatlaporan', fn() => view('buatlaporan'));
Route::get('/datalaporan', fn() => view('datalaporan'));
Route::get('/notifikasi', fn() => view('notifikasi'));
Route::get('/rasiopelaporan', fn() => view('rasiopelaporan'));
Route::get('/laporansaya', fn() => view('laporansaya'));
Route::get('/kotaktinjauan', fn() => view('kotaktinjauan'));
