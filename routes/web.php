<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BhpItemController;
use App\Http\Controllers\BhpReportController;
use App\Http\Controllers\BhpRequestController;
use App\Http\Controllers\BhpStockOpnameController;
use App\Http\Controllers\BhpTransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GeneralLetterController;
use App\Http\Controllers\GuestBookController;
use App\Http\Controllers\IncomingLetterController;
use App\Http\Controllers\LetterClassificationController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OfficialTravelController;
use App\Http\Controllers\OutgoingLetterController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\SecureFileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'piket'
            ? redirect()->route('kunjungan.index')
            : redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Public Kiosk Buku Tamu Digital
Route::get('/buku-tamu', [GuestBookController::class, 'kiosk'])->name('buku-tamu.kiosk');
Route::post('/buku-tamu/unlock', [GuestBookController::class, 'unlockKiosk'])->middleware('throttle:login')->name('buku-tamu.unlock');
Route::post('/buku-tamu', [GuestBookController::class, 'storeKiosk'])->middleware('throttle:kiosk-submit')->name('buku-tamu.store');

// Public Formulir Permintaan Barang Habis Pakai (Tanpa Login)
Route::get('/permintaan-bhp', [BhpRequestController::class, 'createPublic'])->name('bhp.permintaan.public');
Route::post('/permintaan-bhp', [BhpRequestController::class, 'storePublic'])->middleware('throttle:kiosk-submit')->name('bhp.permintaan.store');

// Authenticated Routes
Route::middleware(['auth', 'role:kepala_sekolah,admin_tu,staf_tu,piket'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:kepala_sekolah,admin_tu,staf_tu')
        ->name('dashboard');

    Route::get('/notifications/summary', [NotificationController::class, 'summary'])
        ->name('notifications.summary');

    // Manajemen Kunjungan
    Route::middleware('role:admin_tu,staf_tu,piket')->group(function () {
        Route::get('/kunjungan', [GuestBookController::class, 'index'])->name('kunjungan.index');
        Route::post('/kunjungan/{guest}/checkout', [GuestBookController::class, 'checkout'])->name('kunjungan.checkout');
        Route::get('/kunjungan/cetak', [GuestBookController::class, 'cetak'])->name('kunjungan.cetak');
        Route::get('/kunjungan/qr-cetak', [GuestBookController::class, 'qrCetak'])->name('kunjungan.qr-cetak');
        Route::get('/kunjungan/export-csv', [GuestBookController::class, 'exportCsv'])->name('kunjungan.export-csv');
    });
    Route::middleware('role:admin_tu')->group(function () {
        Route::get('/kunjungan/{guest}/edit', [GuestBookController::class, 'edit'])->name('kunjungan.edit');
        Route::put('/kunjungan/{guest}', [GuestBookController::class, 'update'])->name('kunjungan.update');
        Route::delete('/kunjungan/{guest}', [GuestBookController::class, 'destroy'])->name('kunjungan.destroy');
    });

    // Master Klasifikasi Surat
    Route::resource('klasifikasi-surat', LetterClassificationController::class)
        ->parameters(['klasifikasi-surat' => 'classification'])
        ->except(['show'])
        ->middleware('role:admin_tu');

    // Surat Masuk & Disposisi
    Route::middleware('role:admin_tu,staf_tu')->group(function () {
        Route::get('/surat-masuk/create', [IncomingLetterController::class, 'create'])->name('surat-masuk.create');
        Route::post('/surat-masuk', [IncomingLetterController::class, 'store'])->name('surat-masuk.store');
        Route::get('/surat-masuk/{incomingLetter}/edit', [IncomingLetterController::class, 'edit'])->name('surat-masuk.edit');
        Route::put('/surat-masuk/{incomingLetter}', [IncomingLetterController::class, 'update'])->name('surat-masuk.update');
        Route::delete('/surat-masuk/{incomingLetter}', [IncomingLetterController::class, 'destroy'])->name('surat-masuk.destroy');
    });
    Route::middleware('role:kepala_sekolah,admin_tu,staf_tu')->group(function () {
        Route::get('/surat-masuk', [IncomingLetterController::class, 'index'])->name('surat-masuk.index');
        Route::get('/surat-masuk/{incomingLetter}', [IncomingLetterController::class, 'show'])->name('surat-masuk.show');
        Route::get('/surat-masuk/{incomingLetter}/cetak-disposisi', [IncomingLetterController::class, 'cetakDisposisi'])->name('surat-masuk.cetak-disposisi');
        Route::patch('/disposisi/{disposition}', [IncomingLetterController::class, 'updateDisposition'])->name('disposisi.update');
    });
    Route::post('/surat-masuk/{incomingLetter}/disposisi', [IncomingLetterController::class, 'storeDisposition'])
        ->middleware('role:kepala_sekolah,admin_tu')
        ->name('surat-masuk.disposisi.store');

    // Surat Keluar
    Route::middleware('role:admin_tu,staf_tu')->group(function () {
        Route::get('/surat-keluar/create', [OutgoingLetterController::class, 'create'])->name('surat-keluar.create');
        Route::post('/surat-keluar', [OutgoingLetterController::class, 'store'])->name('surat-keluar.store');
        Route::get('/surat-keluar/{outgoingLetter}/edit', [OutgoingLetterController::class, 'edit'])->name('surat-keluar.edit');
        Route::put('/surat-keluar/{outgoingLetter}', [OutgoingLetterController::class, 'update'])->name('surat-keluar.update');
        Route::delete('/surat-keluar/{outgoingLetter}', [OutgoingLetterController::class, 'destroy'])->name('surat-keluar.destroy');
    });
    Route::middleware('role:kepala_sekolah,admin_tu,staf_tu')->group(function () {
        Route::get('/surat-keluar', [OutgoingLetterController::class, 'index'])->name('surat-keluar.index');
        Route::get('/surat-keluar/{outgoingLetter}', [OutgoingLetterController::class, 'show'])->name('surat-keluar.show');
        Route::get('/surat-keluar/{outgoingLetter}/cetak', [OutgoingLetterController::class, 'cetak'])->name('surat-keluar.cetak');
    });

    // Surat Perjalanan Dinas (SPPD)
    Route::middleware('role:admin_tu,staf_tu')->group(function () {
        Route::get('/surat-perjalanan-dinas/create', [OfficialTravelController::class, 'create'])->name('sppd.create');
        Route::post('/surat-perjalanan-dinas', [OfficialTravelController::class, 'store'])->name('sppd.store');
        Route::get('/surat-perjalanan-dinas/{officialTravel}/edit', [OfficialTravelController::class, 'edit'])->name('sppd.edit');
        Route::put('/surat-perjalanan-dinas/{officialTravel}', [OfficialTravelController::class, 'update'])->name('sppd.update');
        Route::delete('/surat-perjalanan-dinas/{officialTravel}', [OfficialTravelController::class, 'destroy'])->name('sppd.destroy');
    });
    Route::post('/surat-perjalanan-dinas/{officialTravel}/approve', [OfficialTravelController::class, 'approve'])
        ->middleware('role:kepala_sekolah,admin_tu')
        ->name('sppd.approve');
    Route::middleware('role:kepala_sekolah,admin_tu,staf_tu')->group(function () {
        Route::get('/surat-perjalanan-dinas', [OfficialTravelController::class, 'index'])->name('sppd.index');
        Route::get('/surat-perjalanan-dinas/{officialTravel}', [OfficialTravelController::class, 'show'])->name('sppd.show');
        Route::get('/surat-perjalanan-dinas/{officialTravel}/cetak', [OfficialTravelController::class, 'cetak'])->name('sppd.cetak');
        Route::get('/surat-perjalanan-dinas/{officialTravel}/cetak-spt', [OfficialTravelController::class, 'cetakSpt'])->name('sppd.cetak-spt');
    });

    // Surat Umum
    Route::middleware('role:admin_tu,staf_tu')->group(function () {
        Route::get('/surat-umum/create', [GeneralLetterController::class, 'create'])->name('surat-umum.create');
        Route::post('/surat-umum', [GeneralLetterController::class, 'store'])->name('surat-umum.store');
        Route::get('/surat-umum/{generalLetter}/edit', [GeneralLetterController::class, 'edit'])->name('surat-umum.edit');
        Route::put('/surat-umum/{generalLetter}', [GeneralLetterController::class, 'update'])->name('surat-umum.update');
        Route::delete('/surat-umum/{generalLetter}', [GeneralLetterController::class, 'destroy'])->name('surat-umum.destroy');
    });
    Route::middleware('role:kepala_sekolah,admin_tu,staf_tu')->group(function () {
        Route::get('/surat-umum', [GeneralLetterController::class, 'index'])->name('surat-umum.index');
        Route::get('/surat-umum/{generalLetter}', [GeneralLetterController::class, 'show'])->name('surat-umum.show');
        Route::get('/surat-umum/{generalLetter}/cetak', [GeneralLetterController::class, 'cetak'])->name('surat-umum.cetak');
    });

    // Modul Stok Barang Habis Pakai (BHP)
    Route::prefix('bhp')->name('bhp.')->group(function () {
        Route::middleware('role:admin_tu,staf_tu')->group(function () {
            Route::get('/items/create', [BhpItemController::class, 'create'])->name('items.create');
            Route::post('/items', [BhpItemController::class, 'store'])->name('items.store');
            Route::get('/items/{item}/edit', [BhpItemController::class, 'edit'])->name('items.edit');
            Route::put('/items/{item}', [BhpItemController::class, 'update'])->name('items.update');
            Route::delete('/items/{item}', [BhpItemController::class, 'destroy'])->name('items.destroy');

            Route::get('/masuk', [BhpTransactionController::class, 'indexMasuk'])->name('masuk.index');
            Route::get('/masuk/create', [BhpTransactionController::class, 'createMasuk'])->name('masuk.create');
            Route::post('/masuk', [BhpTransactionController::class, 'storeMasuk'])->name('masuk.store');

            Route::get('/keluar', [BhpTransactionController::class, 'indexKeluar'])->name('keluar.index');
            Route::get('/keluar/create', [BhpTransactionController::class, 'createKeluar'])->name('keluar.create');
            Route::post('/keluar', [BhpTransactionController::class, 'storeKeluar'])->name('keluar.store');

            Route::get('/stock-opname/create', [BhpStockOpnameController::class, 'create'])->name('stock-opname.create');
            Route::post('/stock-opname', [BhpStockOpnameController::class, 'store'])->name('stock-opname.store');

            Route::post('/permintaan/{bhpRequest}/setujui', [BhpRequestController::class, 'approve'])->name('permintaan.approve');
            Route::post('/permintaan/{bhpRequest}/tolak', [BhpRequestController::class, 'reject'])->name('permintaan.reject');
        });

        Route::middleware('role:admin_tu')->group(function () {
            Route::post('/stock-opname/{stockOpname}/validasi', [BhpStockOpnameController::class, 'validateOpname'])
                ->name('stock-opname.validasi');

            Route::get('/masuk/{transaction}/edit', [BhpTransactionController::class, 'editMasuk'])->name('masuk.edit');
            Route::put('/masuk/{transaction}', [BhpTransactionController::class, 'updateMasuk'])->name('masuk.update');
            Route::delete('/masuk/{transaction}', [BhpTransactionController::class, 'destroyMasuk'])->name('masuk.destroy');

            Route::get('/keluar/{transaction}/edit', [BhpTransactionController::class, 'editKeluar'])->name('keluar.edit');
            Route::put('/keluar/{transaction}', [BhpTransactionController::class, 'updateKeluar'])->name('keluar.update');
            Route::delete('/keluar/{transaction}', [BhpTransactionController::class, 'destroyKeluar'])->name('keluar.destroy');

            Route::get('/stock-opname/{stockOpname}/edit', [BhpStockOpnameController::class, 'edit'])->name('stock-opname.edit');
            Route::put('/stock-opname/{stockOpname}', [BhpStockOpnameController::class, 'update'])->name('stock-opname.update');
            Route::delete('/stock-opname/{stockOpname}', [BhpStockOpnameController::class, 'destroy'])->name('stock-opname.destroy');

            Route::get('/permintaan/{bhpRequest}/edit', [BhpRequestController::class, 'edit'])->name('permintaan.edit');
            Route::put('/permintaan/{bhpRequest}', [BhpRequestController::class, 'update'])->name('permintaan.update');
            Route::delete('/permintaan/{bhpRequest}', [BhpRequestController::class, 'destroy'])->name('permintaan.destroy');
        });

        Route::middleware('role:kepala_sekolah,admin_tu,staf_tu')->group(function () {
            Route::get('/items', [BhpItemController::class, 'index'])->name('items.index');
            Route::get('/items/{item}/kartu-stok', [BhpItemController::class, 'kartuStok'])->name('items.kartu-stok');
            Route::get('/permintaan', [BhpRequestController::class, 'index'])->name('permintaan.index');
            Route::get('/stock-opname', [BhpStockOpnameController::class, 'index'])->name('stock-opname.index');
            Route::get('/laporan', [BhpReportController::class, 'index'])->name('laporan.index');
            Route::get('/laporan/cetak', [BhpReportController::class, 'cetak'])->name('laporan.cetak');
        });
    });

    // Manajemen Pengguna (Admin TU)
    Route::resource('users', UserController::class)
        ->except(['show'])
        ->middleware('role:admin_tu');

    // Monitoring Pembuatan Surat & Persetujuan Barang Keluar (Admin TU)
    Route::middleware('role:admin_tu')->prefix('monitoring')->name('monitoring.')->group(function () {
        Route::get('/surat', [MonitoringController::class, 'surat'])->name('surat');
        Route::get('/bhp', [MonitoringController::class, 'bhp'])->name('bhp');
    });

    // Data Guru & Karyawan
    Route::middleware('role:admin_tu,staf_tu')->group(function () {
        Route::get('/pegawai/create', [EmployeeController::class, 'create'])->name('pegawai.create');
        Route::post('/pegawai', [EmployeeController::class, 'store'])->name('pegawai.store');
        Route::get('/pegawai/{employee}/edit', [EmployeeController::class, 'edit'])->name('pegawai.edit');
        Route::put('/pegawai/{employee}', [EmployeeController::class, 'update'])->name('pegawai.update');
        Route::post('/pegawai/import', [EmployeeController::class, 'import'])->name('pegawai.import');
    });
    Route::delete('/pegawai/{employee}', [EmployeeController::class, 'destroy'])
        ->middleware('role:admin_tu')
        ->name('pegawai.destroy');
    Route::middleware('role:kepala_sekolah,admin_tu,staf_tu')->group(function () {
        Route::get('/pegawai', [EmployeeController::class, 'index'])->name('pegawai.index');
        Route::get('/pegawai/template', [EmployeeController::class, 'downloadTemplate'])->name('pegawai.template');
    });

    // Scanner Printer API (Admin TU & Staf TU)
    Route::middleware('role:admin_tu,staf_tu')->prefix('scanner')->name('scanner.')->group(function () {
        Route::get('/detect', [ScannerController::class, 'detect'])->name('detect');
        Route::post('/scan', [ScannerController::class, 'scan'])->name('scan');
        Route::get('/preview/{filename}', [ScannerController::class, 'previewTemp'])->name('preview');
    });

    // Secure Private File Serving
    Route::prefix('files')->name('files.')->group(function () {
        Route::get('/surat-masuk/{incomingLetter}', [SecureFileController::class, 'suratMasuk'])
            ->middleware('role:kepala_sekolah,admin_tu,staf_tu')
            ->name('surat-masuk');
        Route::get('/surat-keluar/{outgoingLetter}', [SecureFileController::class, 'suratKeluar'])
            ->middleware('role:kepala_sekolah,admin_tu,staf_tu')
            ->name('surat-keluar');
        Route::get('/sppd/{officialTravel}', [SecureFileController::class, 'sppd'])
            ->middleware('role:kepala_sekolah,admin_tu,staf_tu')
            ->name('sppd');
        Route::get('/surat-umum/{generalLetter}', [SecureFileController::class, 'suratUmum'])
            ->middleware('role:kepala_sekolah,admin_tu,staf_tu')
            ->name('surat-umum');
        Route::get('/buku-tamu/{guest}/{type}', [SecureFileController::class, 'bukuTamu'])
            ->whereIn('type', ['foto', 'ttd'])
            ->middleware('role:kepala_sekolah,admin_tu,staf_tu,piket')
            ->name('buku-tamu');
        Route::get('/bhp-nota/{transaction}', [SecureFileController::class, 'bhpNota'])
            ->middleware('role:kepala_sekolah,admin_tu,staf_tu')
            ->name('bhp-nota');
    });
});
