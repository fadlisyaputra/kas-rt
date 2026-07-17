<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IuranController;
use App\Http\Controllers\CashTransactionController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\KoperasiController;
use App\Http\Controllers\BankSampahController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\PosyanduController;
use App\Http\Controllers\RondaController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\RukemController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\TagihanController;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/quick-login/{email}', [AuthController::class, 'quickLogin'])->name('quick-login');

// Authenticated Routes (All 15 Modules Suite)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Modul Pengurus RT
    Route::get('/pengurus', [PengurusController::class, 'index'])->name('pengurus.index');
    Route::middleware(['role:superadmin,rt'])->group(function () {
        Route::post('/pengurus/tambah', [PengurusController::class, 'store'])->name('pengurus.store');
        Route::delete('/pengurus/{id}', [PengurusController::class, 'destroy'])->name('pengurus.destroy');
    });

    // 2. Modul Kas RT & Ledger
    Route::get('/kas', [CashTransactionController::class, 'index'])->name('kas.index');
    Route::middleware(['role:superadmin,bendahara'])->group(function () {
        Route::post('/kas/tambah', [CashTransactionController::class, 'store'])->name('kas.store');
        Route::delete('/kas/{id}', [CashTransactionController::class, 'destroy'])->name('kas.destroy');
    });

    // Modul Iuran Warga
    Route::get('/iuran', [IuranController::class, 'index'])->name('iuran.index');
    Route::post('/iuran/bayar', [IuranController::class, 'storePayment'])->name('iuran.pay');
    Route::middleware(['role:superadmin,bendahara'])->group(function () {
        Route::post('/iuran/jenis', [IuranController::class, 'storeType'])->name('iuran.store_type');
        Route::post('/iuran/verifikasi/{id}', [IuranController::class, 'verifyPayment'])->name('iuran.verify');

        // Kategori Iuran
        Route::post('/iuran/kategori', [IuranController::class, 'storeCategory'])->name('tagihan.category.store');
        Route::post('/iuran/kategori/update/{id}', [IuranController::class, 'updateCategory'])->name('tagihan.category.update');
        Route::delete('/iuran/kategori/delete/{id}', [IuranController::class, 'destroyCategory'])->name('tagihan.category.destroy');
    });

    // 3. Modul Koperasi Warga
    Route::get('/koperasi', [KoperasiController::class, 'index'])->name('koperasi.index');
    Route::post('/koperasi/pinjaman', [KoperasiController::class, 'storeLoan'])->name('koperasi.store_loan');
    Route::middleware(['role:superadmin,bendahara'])->group(function () {
        Route::post('/koperasi/simpanan', [KoperasiController::class, 'storeSaving'])->name('koperasi.store_saving');
        Route::post('/koperasi/verifikasi/{id}', [KoperasiController::class, 'verifyLoan'])->name('koperasi.verify_loan');
    });

    // 4. Modul Bank Sampah
    Route::get('/bank-sampah', [BankSampahController::class, 'index'])->name('bank_sampah.index');
    Route::middleware(['role:superadmin,bendahara'])->group(function () {
        Route::post('/bank-sampah/tambah', [BankSampahController::class, 'store'])->name('bank_sampah.store');
    });

    // 5. Modul UMKM Warga
    Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm.index');
    Route::post('/umkm/tambah', [UmkmController::class, 'store'])->name('umkm.store');
    Route::delete('/umkm/{id}', [UmkmController::class, 'destroy'])->name('umkm.destroy');

    // 6. Modul Surat Menyurat
    Route::get('/surat', [SuratController::class, 'index'])->name('surat.index');
    Route::post('/surat/request', [SuratController::class, 'store'])->name('surat.store');
    Route::middleware(['role:superadmin,rt,sekretaris'])->group(function () {
        Route::post('/surat/verifikasi/{id}', [SuratController::class, 'verify'])->name('surat.verify');
    });

    // 7. Modul Posyandu
    Route::get('/posyandu', [PosyanduController::class, 'index'])->name('posyandu.index');
    Route::post('/posyandu/daftar', [PosyanduController::class, 'storeRegistration'])->name('posyandu.register');
    Route::middleware(['role:superadmin,rt,sekretaris'])->group(function () {
        Route::post('/posyandu/tambah', [PosyanduController::class, 'store'])->name('posyandu.store');
        Route::delete('/posyandu/{id}', [PosyanduController::class, 'destroy'])->name('posyandu.destroy');
    });

    // 8. Modul Ronda & Keamanan
    Route::get('/ronda', [RondaController::class, 'index'])->name('ronda.index');
    Route::middleware(['role:superadmin,rt'])->group(function () {
        Route::post('/ronda/tambah', [RondaController::class, 'store'])->name('ronda.store');
        Route::delete('/ronda/{id}', [RondaController::class, 'destroy'])->name('ronda.destroy');
        Route::post('/ronda/petugas/tambah', [RondaController::class, 'addMember'])->name('ronda.add_member');
    });
    Route::post('/ronda/absensi', [RondaController::class, 'storeAttendance'])->name('ronda.absensi');
    Route::post('/ronda/laporan', [RondaController::class, 'storeReport'])->name('ronda.report');

    // 9. Modul Kegiatan RT
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::middleware(['role:superadmin,rt,sekretaris'])->group(function () {
        Route::post('/kegiatan/tambah', [KegiatanController::class, 'store'])->name('kegiatan.store');
        Route::post('/kegiatan/status/{id}', [KegiatanController::class, 'updateStatus'])->name('kegiatan.update_status');
    });

    // 10. Modul Data Warga
    Route::middleware(['role:superadmin,bendahara,rt,sekretaris'])->group(function () {
        Route::get('/warga', [WargaController::class, 'index'])->name('warga.index');
        Route::post('/warga/tambah', [WargaController::class, 'store'])->name('warga.store');
        Route::put('/warga/{id}/update', [WargaController::class, 'update'])->name('warga.update');
    });
    Route::middleware(['role:superadmin'])->group(function () {
        Route::delete('/warga/{id}/delete', [WargaController::class, 'destroy'])->name('warga.destroy');
    });
    Route::middleware(['role:superadmin,rt,sekretaris'])->group(function () {
        Route::post('/warga/{id}/approve', [WargaController::class, 'approve'])->name('warga.approve');
        Route::post('/warga/{id}/reject', [WargaController::class, 'reject'])->name('warga.reject');
    });

    // 11. Modul Rukem (Rukun Kematian)
    Route::get('/rukem', [RukemController::class, 'index'])->name('rukem.index');
    Route::middleware(['role:superadmin,bendahara,rt,warga'])->group(function () {
        Route::post('/rukem/tambah', [RukemController::class, 'store'])->name('rukem.store');
    });

    // 12. Modul Aspirasi & Aduan Warga
    Route::get('/aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.index');
    Route::post('/aspirasi/tambah', [AspirasiController::class, 'store'])->name('aspirasi.store');
    Route::middleware(['role:superadmin,rt,sekretaris'])->group(function () {
        Route::post('/aspirasi/tanggapi/{id}', [AspirasiController::class, 'respond'])->name('aspirasi.respond');
    });

    // 13. Modul Aset & Inventaris RT
    Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');
    Route::post('/aset/pinjam', [AsetController::class, 'storeLoan'])->name('aset.store_loan');
    Route::middleware(['role:superadmin,bendahara,rt,sekretaris'])->group(function () {
        Route::post('/aset/tambah', [AsetController::class, 'storeAsset'])->name('aset.store_asset');
        Route::post('/aset/verifikasi/{id}', [AsetController::class, 'verifyLoan'])->name('aset.verify_loan');
    });

    // 14. Modul Pengumuman
    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::middleware(['role:superadmin,bendahara,rt,sekretaris'])->group(function () {
        Route::post('/pengumuman/tambah', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/pengumuman/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });

    // 15. Modul Pengaturan Profil
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/pengaturan/simpan', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/pengaturan/backup', [SettingController::class, 'backup'])->name('settings.backup')->middleware('role:superadmin,rt');

    // 16. Modul Log Aktivitas Sistem
    Route::get('/aktivitas', [ActivityLogController::class, 'index'])->name('aktivitas.index')->middleware('role:superadmin,rt,sekretaris');

    // 17. Modul Tagihan Warga
    Route::middleware(['role:superadmin,bendahara,rt'])->group(function () {
        Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
        Route::post('/tagihan/generate', [TagihanController::class, 'generate'])->name('tagihan.generate');
        Route::post('/tagihan/bayar-tunai/{id}', [TagihanController::class, 'payCash'])->name('tagihan.pay_cash');
        Route::get('/tagihan/kategori', [IuranController::class, 'indexCategory'])->name('tagihan.category.index');
    });

    Route::middleware(['role:warga'])->group(function () {
        Route::get('/warga/tagihan', [TagihanController::class, 'wargaIndex'])->name('tagihan.warga');
        Route::post('/tagihan/bayar-qris/{id}', [TagihanController::class, 'payQris'])->name('tagihan.pay_qris');
    });
});

