<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ChangePasswordController;


/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

// Login
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.post');


// Register
Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'store'])
    ->name('register.store');


// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
   /*
|--------------------------------------------------------------------------
| Forgot Password
|--------------------------------------------------------------------------
*/

Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])
->name('password.update');


/*
|--------------------------------------------------------------------------
| Ubah Password Setelah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

Route::get('/ubah-password', [ChangePasswordController::class, 'showChangeForm'])
    ->name('password.form');

Route::post('/ubah-password', [ChangePasswordController::class, 'changePassword'])
    ->name('password.change');
});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');
});

Route::get('/admin/laporan/export-excel', [AuthController::class, 'exportExcel'])
    ->name('admin.export-excel');

Route::get('/admin/laporan/export-pdf', [AuthController::class, 'exportPdf'])
    ->name('admin.export-pdf');
/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('admin')
    ->group(function () {

        // Data Petani
        Route::get('/data-petani', [AuthController::class, 'dataPetani'])
            ->name('admin.data-petani');

        // Tambah Petani
        Route::get('/tambah-petani', [AuthController::class, 'tambahPetani'])
            ->name('admin.tambah-petani');

        Route::post('/tambah-petani', [AuthController::class, 'simpanPetani'])
            ->name('admin.simpan-petani');

        // Edit Petani
        Route::get('/edit-petani/{id}', [AuthController::class, 'editPetani'])
            ->name('admin.edit-petani');

        Route::put('/update-petani/{id}', [AuthController::class, 'updatePetani'])
            ->name('admin.update-petani');

        // Hapus Petani
        Route::delete('/hapus-petani/{id}', [AuthController::class, 'hapusPetani'])
            ->name('admin.hapus-petani');


        // Data Produksi
        Route::get('/data-produksi', [AuthController::class, 'dataProduksi'])
            ->name('admin.data-produksi');

        // Penyaluran
        Route::get('/penyaluran', [AuthController::class, 'penyaluran'])
            ->name('admin.penyaluran');

        // Penjualan
        Route::get('/penjualan', [AuthController::class, 'penjualan'])
            ->name('admin.penjualan');

        // Laporan
        Route::get('/laporan', [AuthController::class, 'laporan'])
            ->name('admin.laporan');

        // Pengguna
        Route::get('/pengguna', [AuthController::class, 'pengguna'])
            ->name('admin.pengguna');

        // Pengaturan
        Route::get('/pengaturan', [AuthController::class, 'pengaturan'])
            ->name('admin.pengaturan');
            // Profil Admin
Route::get('/profil', [AuthController::class, 'profilAdmin'])
->name('admin.profil');

// Update Profil Admin
Route::put('/profil/update', [AuthController::class, 'updateProfilAdmin'])
->name('admin.update-profil');
// Pengguna
Route::get('/tambah-pengguna', [AuthController::class, 'tambahPengguna'])
    ->name('admin.tambah-pengguna');

Route::post('/simpan-pengguna', [AuthController::class, 'simpanPengguna'])
    ->name('admin.simpan-pengguna');

Route::get('/edit-pengguna/{id}', [AuthController::class, 'editPengguna'])
    ->name('admin.edit-pengguna');

Route::put('/update-pengguna/{id}', [AuthController::class, 'updatePengguna'])
    ->name('admin.update-pengguna');

Route::delete('/hapus-pengguna/{id}', [AuthController::class, 'hapusPengguna'])
    ->name('admin.hapus-pengguna');
    });


/*
|--------------------------------------------------------------------------
| PETANI
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('petani')
    ->group(function () {

        // Input Produksi
        Route::get('/input-produksi', [AuthController::class, 'inputProduksi'])
            ->name('petani.input-produksi');

        // Simpan Produksi
        Route::post('/input-produksi', [AuthController::class, 'storeProduksi'])
            ->name('petani.input-produksi.store');

        // Riwayat Produksi
        Route::get('/riwayat-produksi', [AuthController::class, 'riwayatProduksi'])
            ->name('petani.riwayat-produksi');

        // Penjualan
        Route::get('/penjualan', [AuthController::class, 'penjualanPetani'])
            ->name('petani.penjualan');

        // Profil
        Route::get('/profil', [AuthController::class, 'profilPetani'])
            ->name('petani.profil');
            Route::put('/petani/update-profil',
    [AuthController::class, 'updateProfilPetani'])
    ->name('petani.updateProfil');
    });


/*
|--------------------------------------------------------------------------
| DINAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('dinas')
    ->group(function () {

        // Monitoring
        Route::get('/monitoring', [AuthController::class, 'monitoring'])
            ->name('dinas.monitoring');

        // Laporan
        Route::get('/laporan', [AuthController::class, 'laporan'])
        ->name('dinas.laporan');

        // Rekap Desa
        Route::get('/rekap-desa', [AuthController::class, 'rekapDesa'])
    ->name('dinas.rekap-desa');
    Route::get('/rekap-desa/export-excel', [AuthController::class, 'exportRekapDesaExcel'])
    ->name('rekap.desa.excel');

Route::get('/rekap-desa/export-pdf', [AuthController::class, 'exportRekapDesaPdf'])
    ->name('rekap.desa.pdf');

        // Profil
        Route::get('/profil', [AuthController::class, 'profilDinas'])
            ->name('dinas.profil');
            Route::put('/dinas/update-profil',
    [AuthController::class, 'updateProfil'])
    ->name('dinas.updateProfil');
    });