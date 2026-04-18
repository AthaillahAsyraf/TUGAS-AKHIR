<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\BabController;
use App\Http\Controllers\SeminarController;
use App\Http\Controllers\SelesaiController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\AuthManualController;

/*
|--------------------------------------------------------------------------
| AUTH MANUAL (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthManualController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthManualController::class, 'login'])
        ->name('login.post');

    Route::get('/register', [AuthManualController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthManualController::class, 'register'])
        ->name('register.post');
});

Route::post('/logout', [AuthManualController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});


/*
|--------------------------------------------------------------------------
| ADMIN AREA (PROTECTED)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/lokasi', [LokasiController::class, 'index'])
        ->name('lokasi.index');

    Route::get('/lokasi/{id}', [LokasiController::class, 'show'])
        ->name('lokasi.show');

    Route::get('/bab', [BabController::class, 'index'])
        ->name('bab.index');

    // ✅ UPDATE BAB
    Route::post('/bab/{id}/update', [BabController::class, 'update'])
        ->name('bab.update');

    Route::get('/seminar', [SeminarController::class, 'index'])
        ->name('seminar.index');

    // ✅ UPDATE SEMINAR
    Route::post('/seminar/{id}/update', [SeminarController::class, 'update'])
        ->name('seminar.update');

    Route::get('/selesai', [SelesaiController::class, 'index'])
        ->name('selesai.index');

    Route::get('/input', [InputController::class, 'index'])
        ->name('input.index');

    Route::post('/input/mahasiswa', [InputController::class, 'storeMahasiswa'])
        ->name('input.mahasiswa.store');

    Route::post('/input/lokasi', [InputController::class, 'storeLokasi'])
        ->name('input.lokasi.store');
});
