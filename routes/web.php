<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelolaAlatController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PetugasController;

Route::post('/petugas/peminjaman/{id}/setujui',
    [PetugasController::class, 'setujui']
)->name('petugas.setujui');

Route::get('/', function () {
    return redirect('/login');
});
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

//admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index']);

        // USERS
        Route::resource('/users', UserController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/kelola_alat', [KelolaAlatController::class, 'index']);
        Route::post('/alat', [KelolaAlatController::class, 'store']);
        Route::put('/alat/{id}', [KelolaAlatController::class, 'update']);
        Route::delete('/alat/{id}', [KelolaAlatController::class, 'destroy']);

        Route::post('/kategori', [KategoriController::class, 'store']);
        Route::put('/kategori/{id}', [KategoriController::class, 'update']);
        Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']);

        Route::get('/peminjaman', [TransaksiController::class, 'index']);
        Route::delete('/peminjaman/{id}', [TransaksiController::class, 'destroy']);
        Route::get('/peminjaman/export', [TransaksiController::class, 'export']);

        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index']);

});

//petugas
Route::middleware(['auth','role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [PetugasController::class, 'dashboard']);

        Route::get('/peminjaman', [PetugasController::class, 'index']);
        Route::post('/peminjaman/{id}/setujui', [PetugasController::class, 'setujui']);
        Route::post('/peminjaman/{id}/tolak', [PetugasController::class, 'tolak']);

        Route::get('/monitoring', [PetugasController::class, 'monitoring']);
        Route::post('/pengembalian/{id}', [PetugasController::class, 'kembalikan']);

        Route::get('/riwayat', [PetugasController::class, 'riwayat'])
            ->name('riwayat');

        Route::get('/riwayat/export', [PetugasController::class, 'exportRiwayat'])
            ->name('riwayat.export');

});

//peminjam
Route::middleware(['auth','role:peminjam'])->get('/peminjam/dashboard', function () {
    return view('peminjam.dashboard');
    });

        Route::middleware(['auth','role:peminjam'])
            ->prefix('peminjam')
            ->group(function () {

            Route::get('/alat', [AlatController::class, 'index']);
            Route::post('/alat', [PeminjamController::class, 'store']);

            Route::get('/pengajuan', [PeminjamController::class, 'pengajuan']);
            Route::get('/riwayat', [PeminjamController::class, 'riwayat']);
            Route::post('/update/{id}', [PeminjamController::class, 'updatePengajuan']);
        });

        Route::middleware(['auth','role:peminjam'])->group(function () {
            Route::get('/peminjam/alat', [AlatController::class, 'index']);
            Route::post('/peminjam/alat', [AlatController::class, 'store']);
        });

        Route::middleware(['auth','role:peminjam'])->prefix('peminjam')->group(function () {
            Route::get('/alat', [AlatController::class, 'index']);
            Route::post('/peminjaman', [PeminjamController::class, 'store']);
            Route::get('/peminjaman', [PeminjamController::class, 'pengajuan']);
});
