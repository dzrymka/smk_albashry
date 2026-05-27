<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardSiswaController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/photo-user/{filename}', function ($filename) {

    $path = 'photo-user/' . $filename;

    if (!Storage::disk('private')->exists($path)) {

        abort(404);
    }

    return response()->file(
        storage_path('app/private/' . $path)
    );
})->name('photo.user');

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

/* ================= MENU ================= */

Route::get('/kegiatan-sekolah', function () {
    return view('menu.kegiatan_sekolah');
})->name('kegiatan.sekolah');

Route::get('/program-sekolah', function () {
    return view('menu.program_sekolah');
})->name('program.sekolah');

Route::get('/teaching-factory', function () {
    return view('menu.teaching_factory');
})->name('teaching.factory');

Route::get('/program-inovasi', function () {
    return view('menu.program_inovasi');
})->name('program.inovasi');

Route::get('/bisnis-center', function () {
    return view('menu.bisnis_center');
})->name('bisnis.center');

Route::get('/pengembangan-sekolah', function () {
    return view('menu.pengembangan_sekolah');
})->name('pengembangan.sekolah');


/* ================= KESISWAAN ================= */
Route::get('/prestasi-siswa', function () {
    return view('kesiswaan.prestasi_siswa');
})->name('prestasi.siswa');

Route::get('/informasi-peserta-didik', function () {
    return view('kesiswaan.informasi_peserta_didik');
})->name('informasi.peserta');

Route::get('/ekstrakurikuler', function () {
    return view('kesiswaan.ekstrakurikuler');
})->name('ekstrakurikuler');

Route::get('/osis', function () {
    return view('kesiswaan.osis');
})->name('osis');

Route::get('/beasiswa', function () {
    return view('kesiswaan.beasiswa');
})->name('beasiswa');

Route::get('/pemetaan-jurusan', function () {
    return view('kesiswaan.pemetaan_jurusan');
})->name('pemetaan.jurusan');


/* ================= KURIKULUM ================= */
Route::get('/jurusan', function () {
    return view('kurikulum.jurusan');
})->name('jurusan');
Route::get('/info_kurikulum', function () {
    return view('kurikulum.info_kurikulum');
})->name('info_kurikulum');
Route::get('/kaidah_akademik', function () {
    return view('kurikulum.kaidah_akademik');
})->name('kaidah_akademik');
Route::get('/program_keahlian', function () {
    return view('kurikulum.program_keahlian');
})->name('program_keahlian');

/* ================= PPDB ================= */

Route::get('/ppdb', function () {
    return view('spmb.ppdb');
})->name('ppdb');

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

Route::middleware(['auth', 'role:calon_siswa'])->group(function () {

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
});

Route::middleware(['auth', 'role:admin,guru'])->group(function () {

    /* ================= DASHBOARD ADMIN ================= */
    Route::get('/manajemen-akun', [DashboardController::class, 'manajemenAkun'])
        ->name('manajemen.akun');

    Route::post('/buat-akun', [DashboardController::class, 'buatAkun'])
        ->name('buat.akun');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/permission', [DashboardController::class, 'permission'])
        ->name('permission');

    Route::get('/data-siswa', [DashboardController::class, 'dataSiswa'])
        ->name('data.siswa');

    Route::post('/data-siswa/{id}', [DashboardController::class, 'updateSiswa'])
        ->name('data.siswa.update');

    Route::get('/data-guru', [DashboardController::class, 'dataGuru'])
        ->name('data.guru');

    Route::post('/data-guru/store', [DashboardController::class, 'storeGuru'])
        ->name('data.guru.store');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
