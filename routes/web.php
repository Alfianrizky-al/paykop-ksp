<?php

/*
|--------------------------------------------------------------------------
| CONTROLLER IMPORT
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\Route;

// Core
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

// Master Data
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\AnggotaController;

// Kredit / Pinjaman
use App\Http\Controllers\PengajuanKreditController;
use App\Http\Controllers\EvaluasiKreditController;
use App\Http\Controllers\KeputusanKreditController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\JaminanController;

// Payroll
use App\Http\Controllers\GajiController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PerformaController;

// Simpanan
use App\Http\Controllers\SimpananController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('welcome'))->name('home');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    | Dashboard
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    | Profile
    */
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile',    'edit')->name('profile.edit');
        Route::patch('/profile',  'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    /*
    | Master Data
    */
    Route::resources([
        'pegawai' => PegawaiController::class,
        'jabatan' => JabatanController::class,
        'anggota' => AnggotaController::class,
    ]);

    /*
    | Kredit
    */
    Route::resources([
        'pengajuan-kredit' => PengajuanKreditController::class,
        'evaluasi-kredit'  => EvaluasiKreditController::class,
        'keputusan-kredit' => KeputusanKreditController::class,
    ]);

    /*
    | Pinjaman
    */
    Route::resource('pinjaman', PinjamanController::class);
    Route::controller(PinjamanController::class)->prefix('pinjaman/{pinjaman}')->group(function () {
        Route::get('/history', 'history')->name('pinjaman.history');
        Route::get('/akad',    'akad')->name('pinjaman.akad');
    });

    /*
    | Angsuran
    */
    Route::resource('angsuran', AngsuranController::class);
    // Route::get('/angsuran/bayar/{id}',  [AngsuranController::class, 'create'])->name('angsuran.bayar');
    // Route::get('/angsuran-periode',     [AngsuranController::class, 'periode'])->name('angsuran.periode');

    /*
    | Jaminan
    */
    Route::resource('jaminan', JaminanController::class);

    /*
    | Payroll
    */
    Route::resources([
        'gaji'     => GajiController::class,
        'payroll'  => PayrollController::class,
        'performa' => PerformaController::class,
    ]);
    Route::get('/gaji/{gaji}/slip', [GajiController::class, 'slip'])->name('gaji.slip');

});

/*
|--------------------------------------------------------------------------
| AUTH (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';