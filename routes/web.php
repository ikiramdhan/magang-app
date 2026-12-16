<?php

use App\Http\Controllers\{AbsensiController, AuthController, InternController, LogbookController, MagangController, PanelController, ReviewController, SettingController, TaskController};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'form'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/atur-password/{token}', [AuthController::class, 'setForm']);
    Route::post('/atur-password', [AuthController::class, 'setSave'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [AuthController::class, 'home']);
    Route::post('/keluar', [AuthController::class, 'logout']);
    Route::get('/berkas/selfie/{attendance}/{type}', [MagangController::class, 'selfie']);

    // Anak magang
    Route::middleware('role:magang')->prefix('magang')->group(function () {
        Route::get('/', [MagangController::class, 'home']);
        Route::post('/absen', [MagangController::class, 'absen']);
        Route::post('/izin', [MagangController::class, 'izin']);
        Route::post('/tugas', [MagangController::class, 'storeTask']);
        Route::get('/tugas/{task}', [MagangController::class, 'task']);
        Route::post('/tugas/{task}', [MagangController::class, 'updateTask']);
        Route::get('/riwayat', [MagangController::class, 'history']);
        Route::get('/profil', [MagangController::class, 'profile']);
        Route::post('/profil/password', [MagangController::class, 'password']);
        Route::post('/profil/foto', [MagangController::class, 'photo']);
        Route::delete('/profil/foto', [MagangController::class, 'deletePhoto']);
        Route::get('/notif', [MagangController::class, 'notifTerbaru']);
        Route::get('/notif/{notif}/buka', [MagangController::class, 'notifBuka'])->whereNumber('notif');
        Route::post('/notif/baca', [MagangController::class, 'notifBacaSemua']);
        Route::post('/push/daftar', [MagangController::class, 'pushDaftar']);
        Route::post('/push/hapus', [MagangController::class, 'pushHapus']);
    });

    // Mentor dan admin
    Route::middleware('role:mentor')->prefix('panel')->group(function () {
        Route::get('/', [PanelController::class, 'dashboard']);
        Route::get('/tugas', [TaskController::class, 'index']);
        Route::post('/tugas', [TaskController::class, 'store']);
        Route::delete('/tugas/{task}', [TaskController::class, 'destroy']);
        Route::get('/absensi', [AbsensiController::class, 'index']);
        Route::get('/absensi.csv', [AbsensiController::class, 'csv']);
        Route::get('/absensi/rekap', [AbsensiController::class, 'rekap']);
        Route::post('/absensi/ubah', [AbsensiController::class, 'ubah']);
        Route::post('/absensi/isi-kosong', [AbsensiController::class, 'isiKosong']);
        Route::get('/nilai', [AbsensiController::class, 'nilai']);
        Route::post('/nilai/{user}', [AbsensiController::class, 'nilaiSimpan'])->whereNumber('user');
        Route::get('/absensi/rekap.csv', [AbsensiController::class, 'rekapCsv']);
        Route::get('/absensi/riwayat', [AbsensiController::class, 'riwayatForm']);
        Route::post('/absensi/riwayat', [AbsensiController::class, 'riwayatSave']);
        Route::get('/magang', [InternController::class, 'index']);
        Route::get('/magang/{user}', [InternController::class, 'show'])->whereNumber('user');
        Route::get('/review', [ReviewController::class, 'index']);
        Route::post('/review/{task}', [ReviewController::class, 'decide']);
        Route::get('/logbook', [LogbookController::class, 'index']);
        Route::get('/logbook/cetak', [LogbookController::class, 'print']);
        Route::get('/logbook.csv', [LogbookController::class, 'csv']);
        Route::post('/logbook/{attendance}', [LogbookController::class, 'note']);

        // Hanya admin
        Route::middleware('role:admin')->group(function () {
            Route::get('/pengaturan', [SettingController::class, 'index']);
            Route::post('/pengaturan', [SettingController::class, 'save']);
            Route::get('/akun', [InternController::class, 'accounts']);
            Route::get('/akun/baru', [InternController::class, 'form']);
            Route::post('/akun', [InternController::class, 'save']);
            Route::post('/akun/{user}/undang', [InternController::class, 'invite'])->middleware('throttle:6,1');
            Route::get('/akun/{user}', [InternController::class, 'form']);
            Route::post('/akun/{user}', [InternController::class, 'save']);
        });
    });
});
