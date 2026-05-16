<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardSiswaController;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/struktur-organisasi', function () {
    return view('profile.struktur_organisasi');
})->name('struktur.organisasi');

Route::get('/lambang-sekolah', function () {
    return view('profile.lambang_sekolah');
})->name('lambang.sekolah');

Route::get('/sarana-prasarana', function () {
    return view('profile.sarana_prasarana');
})->name('sarana.prasarana');

Route::get('/akreditasi', function () {
    return view('profile.akreditasi');
})->name('akreditasi');

Route::middleware('guest')->group(function () {

    /* LOGIN */

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login-process', [AuthController::class, 'loginProcess'])
        ->name('login.process');

    /* REGISTER */

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register-process', [AuthController::class, 'registerProcess'])
        ->name('register.process');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardSiswaController::class, 'index'])
        ->name('dashboard');

    Route::get('/data-diri', [DashboardSiswaController::class, 'dataDiri'])
        ->name('data.diri');

    Route::get('/pengajuan-keluhan', [DashboardSiswaController::class, 'keluhan'])
        ->name('keluhan');

    Route::get('/pengaturan-akun', [DashboardSiswaController::class, 'pengaturan'])
        ->name('pengaturan');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::post('/data-diri/update', [DashboardSiswaController::class, 'updateDataDiri'])
        ->name('data.diri.update');
});

Route::middleware('auth')->group(function () {

    /* ================= DASHBOARD SISWA ================= */

    Route::get('/dashboard', [DashboardSiswaController::class, 'index'])
        ->name('dashboard');

    Route::get('/data-diri', [DashboardSiswaController::class, 'dataDiri'])
        ->name('data.diri');

    Route::get('/pengajuan-keluhan', [DashboardSiswaController::class, 'keluhan'])
        ->name('keluhan');

    Route::get('/pengaturan-akun', [DashboardSiswaController::class, 'pengaturan'])
        ->name('pengaturan');

    Route::post('/data-diri/update', [DashboardSiswaController::class, 'updateDataDiri'])
        ->name('data.diri.update');


    /* ================= DASHBOARD ADMIN ================= */

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/permission', [DashboardController::class, 'permission'])
        ->name('permission');

    Route::get('/data-siswa', [DashboardController::class, 'dataSiswa'])
        ->name('data.siswa');

    Route::get('/data-guru', [DashboardController::class, 'dataGuru'])
        ->name('data.guru');

    /* ================= LOGOUT ================= */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
