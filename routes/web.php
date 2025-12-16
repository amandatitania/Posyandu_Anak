<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// =========================
// IMPORT CONTROLLERS
// =========================
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\PenimbanganController;
use App\Http\Controllers\DataPenimbanganController;
use App\Http\Controllers\DataImunisasiController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\ImunisasiController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\GaleriFotoController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\FaqItemController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;

// Controller untuk role warga
use App\Http\Controllers\Warga\DashboardWargaController;
use App\Http\Controllers\Warga\WargaAnakController;
use App\Http\Controllers\Warga\WargaRiwayatController;
use App\Http\Controllers\Warga\WargaEventController;
use App\Http\Controllers\Warga\WargaLaporanController;
use App\Http\Controllers\Warga\WargaProfilController;
use App\Http\Controllers\Warga\WargaPengumumanController;
use App\Http\Controllers\Warga\WargaGaleriController;
use App\Http\Controllers\Warga\WargaFaqController;
use App\Http\Controllers\Warga\WargaSaranController;


// =========================
// LANDING PAGE
// =========================
Route::view('/', 'welcome')->name('landing');

// =========================
// AUTHENTICATION
// =========================
Auth::routes();

// Redirect otomatis dari /home → /dashboard (ADMIN)
Route::get('/home', fn () => redirect()->route('dashboard'))->name('home');

// =========================
// ADMIN AREA (role:admin)
// =========================
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');


    // Dashboard utama admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notif/read-all', [NotificationController::class, 'readAll'])
     ->name('notifications.readAll');

    // Master Data
    Route::resource('anak', AnakController::class);
    Route::get('/anak-export', [AnakController::class, 'export'])->name('anak.export');
    Route::resource('orangtua', OrangTuaController::class);
    Route::resource('dataimunisasi', DataImunisasiController::class);
    Route::resource('datapenimbangan', DataPenimbanganController::class);

    // Pemeriksaan
    Route::get('/pemeriksaan/imunisasi', [PemeriksaanController::class, 'imunisasi'])->name('pemeriksaan.imunisasi');
    Route::get('/pemeriksaan/penimbangan', [PemeriksaanController::class, 'penimbangan'])->name('pemeriksaan.penimbangan');

    // Pencatatan Data
    Route::resource('imunisasi', ImunisasiController::class);
    Route::resource('penimbangan', PenimbanganController::class);

      // Resource galeri untuk admin (CRUD)
    Route::resource('galeri-foto', GaleriFotoController::class);
    Route::resource('pengumuman', PengumumanController::class);
    Route::resource('faq', FaqItemController::class);
    Route::resource('saran', SaranController::class);

    // Event & Laporan
    Route::resource('event', EventController::class);
    Route::resource('laporan', LaporanController::class);
     // Laporan Export
        Route::get('/laporan/export/csv', [LaporanController::class, 'exportCsv'])->name('laporan.export.csv');
        Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
        Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');

    // Helper AJAX — ambil info anak
    Route::get('/anak/{anak}/info', [PenimbanganController::class, 'anakInfo'])->name('anak.info');
});

// =========================
// WARGA AREA (role:warga)
// =========================
Route::prefix('warga')
    ->name('warga.')
    ->middleware(['auth', 'role:warga'])
    ->group(function () {
        Route::get('/dashboard', [DashboardWargaController::class, 'index'])->name('dashboard');


          Route::get('/profil', [WargaProfilController::class, 'index'])
            ->name('profil');

              // Route ini WAJIB ada karena dipanggil oleh Blade
    Route::put('/profil/photo', [WargaProfilController::class, 'updatePhoto'])
        ->name('profil.photo');

             // UPDATE PROFIL
        Route::put('/profil', [WargaProfilController::class, 'update'])
            ->name('profil.update');


        // UPDATE PASSWORD
        Route::put('/profil/password', [WargaProfilController::class, 'updatePassword'])
            ->name('profil.password');


        Route::get('/pengumuman', [WargaPengumumanController::class, 'index'])->name('pengumuman');
        Route::get('/galeri', [WargaGaleriController::class, 'index'])->name('galeri');
        Route::get('/faq', [WargaFaqController::class, 'index'])->name('faq');
        Route::get('/saran', [WargaSaranController::class, 'index'])->name('saran');
        Route::post('/saran', [WargaSaranController::class, 'store'])->name('saran.store');

        // Data Anak (warga hanya lihat anak miliknya)
    Route::get('/anak', [WargaAnakController::class, 'index'])
        ->name('anak');

    // Riwayat pemeriksaan (penimbangan + imunisasi)
    Route::get('/riwayat', [WargaRiwayatController::class, 'index'])
        ->name('riwayat');

    // Daftar event Posyandu
    Route::get('/event', [WargaEventController::class, 'index'])
        ->name('event');

    // Laporan perkembangan anak
    Route::get('/laporan', [WargaLaporanController::class, 'index'])
        ->name('laporan');


    });

// =========================
// RIWAYAT (umum atau admin)
// =========================
Route::prefix('riwayat')->name('riwayat.')->group(function () {
    Route::get('/perkembangan', [RiwayatController::class, 'perkembangan'])->name('perkembangan');
    Route::get('/gizi', [RiwayatController::class, 'gizi'])->name('gizi');
});

// =========================
// FALLBACK (404 redirect)
// =========================
Route::fallback(function () {
    return redirect('/'); // Atau bisa ke view('errors.404');
});

// routes/web.php
Route::get('/debug-user', function () {
    dd(auth()->id(), auth()->user()->name ?? null);
})->middleware('auth');
