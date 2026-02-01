<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SadewaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

Route::get('/home', [SadewaController::class, 'home'])->name('home');

/* CRUD UMUM */
Route::resource('sadewa', SadewaController::class);

/* HALAMAN EKSKUL */
Route::get('/ekskul/jepang', [SadewaController::class, 'jepang'])->name('jepang');
Route::get('/ekskul/drumband', [SadewaController::class, 'drumband'])->name('drumband');
Route::get('/ekskul/fornis', [SadewaController::class, 'fornis'])->name('fornis');
Route::get('/ekskul/pmr', [SadewaController::class, 'pmr'])->name('pmr');
Route::get('/ekskul/voli', [SadewaController::class, 'voli'])->name('voli');
Route::get('/ekskul/bola', [SadewaController::class, 'bola'])->name('bola');
Route::get('/ekskul/tahfidz', [SadewaController::class, 'tahfidz'])->name('tahfidz');
Route::get('/ekskul/tari', [SadewaController::class, 'tari'])->name('tari');
Route::get('/ekskul/pramuka', [SadewaController::class, 'pramuka'])->name('pramuka');
