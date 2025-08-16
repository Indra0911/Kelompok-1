<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\PDFController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AtributController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\SupplierController;

// Admin Controllers
use App\Http\Controllers\Admin\StokController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\ProdukExportController;
use App\Http\Controllers\Manajer\JadwalController;
use App\Http\Controllers\Admin\AktivitasController;
use App\Http\Controllers\Staff\DashboardController;


// Staff Controllers
use App\Http\Controllers\Admin\StokOpnameAdminController;
use App\Http\Controllers\Staff\StokOpnameStaffController;
use App\Http\Controllers\Manajer\InputTransaksiController;

// Manajer Controllers
use App\Http\Controllers\Manajer\StokOpnameManajerController;
use App\Http\Controllers\Admin\AdminController as AdminController;
use App\Http\Controllers\Staff\StaffController as StaffController;
use App\Http\Controllers\Manajer\ManajerController as ManajerController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Manajer\ProdukController as ManajerProdukController;
use App\Http\Controllers\Manajer\LaporanController as ManajerLaporanController;
use App\Http\Controllers\Manajer\SupplierController as ManajerSupplierController;
use App\Http\Controllers\Staff\StokOpnameController as StaffStokOpnameController;

// Other Controllers

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========== Auth & Basic ==========
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/', fn() => view('auth.login'));
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
Route::resource('kategori', KategoriController::class);
// ========== Profile ==========
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
// ========== Pengaturan ==========
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
});








// ========== Admin Routes ==========
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');
    Route::get('/produk/export/pdf', [ProdukExportController::class, 'exportPDF'])->name('produk.export.pdf');
    //  Route hapus banyak kategori
    Route::delete('/kategori/destroy-multiple', [KategoriController::class, 'destroyMultiple'])
    ->name('kategori.destroyMultiple');
    Route::resource('produk', ProdukController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('supplier', SupplierController::class);
    Route::resource('atribut', AtributController::class);
    Route::resource('pengguna', PenggunaController::class);

    Route::get('/produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');

    Route::get('/laporan/transaksi', [AdminLaporanController::class, 'transaksi'])->name('laporan.transaksi');
    Route::get('/laporan/stok', [AdminLaporanController::class, 'laporanStok'])->name('laporan.stok');
    Route::get('/laporan/transaksi', [AdminLaporanController::class, 'laporanTransaksi'])->name('laporan.transaksi');



    // Stok Opname
    Route::get('/opname/riwayat', [StokOpnameAdminController::class, 'index'])->name('opname.index');
    Route::get('/stok-opname/{id}/detail', [StokOpnameAdminController::class, 'detail'])->name('opname.detail');


    Route::prefix('stok')->name('stok.')->group(function () {
        Route::get('/', [StokController::class, 'riwayat'])->name('riwayat');
        Route::get('/minimum', [StokController::class, 'minimum'])->name('minimum');
        Route::post('/minimum/update', [StokController::class, 'updateMinimum'])->name('minimum.update');
    });
    });

    // Route export PDF
    Route::get('/admin/laporan/stok/pdf', [ProdukExportController::class, 'exportStokPDF'])->name('admin.laporan.stok.pdf');
    Route::get('/admin/laporan/transaksi/pdf', [ProdukExportController::class, 'exportTransaksiPDF'])->name('admin.laporan.transaksi.pdf');

    // Partial Aktivitas
    Route::get('/aktivitas/partials', function () {
        $logs = \App\Models\LogAktivitas::with('user')->latest()->limit(50)->get();
        return view('admin.aktivitas.partials', compact('logs'));
    })->middleware(['auth', 'role:admin'])->name('partials.body');

    // IMPORT PDF
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('produk', [ProdukController::class, 'index'])->name('produk.index');
    });

    Route::get('/pdf/import', [PDFController::class, 'showForm'])->name('pdf.form');
    Route::post('/pdf/import', [PDFController::class, 'import'])->name('pdf.import');









// ======== MANAJER ========
Route::middleware(['auth', 'role:manajer'])
    ->prefix('manajer')
    ->name('manajer.')
    ->group(function () {
        Route::get('/dashboard', [ManajerController::class, 'index'])->name('dashboard');

        // Input Data Transaksi
        Route::get('/transaksi', [InputTransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/create', [InputTransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [InputTransaksiController::class, 'store'])->name('transaksi.store');
        Route::resource('/transaksi', InputTransaksiController::class);

        // Produk
        Route::get('/produk', [ManajerProdukController::class, 'index'])->name('produk.index');
        Route::get('/produk/{produk}', [ManajerProdukController::class, 'show'])->name('produk.show');

        // Supplier
        Route::get('/supplier', [ManajerSupplierController::class, 'index'])->name('supplier.index');

        // Stok Opname
        Route::resource('opname', StokOpnameManajerController::class);


        // Laporan
        Route::get('/laporan/stok-barang', [ManajerLaporanController::class, 'stokBarang'])->name('laporan.stokbarang');
        Route::get('/laporan/trx', [ManajerLaporanController::class, 'laporanTransaksi'])->name('laporan.trx');

    });
    Route::middleware(['auth', 'role:manajer'])
    ->prefix('manajer')
    ->name('manajer.')
    ->group(function () {
        // Index Jadwal Manajer
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

        // Form tambah jadwal
        Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');

        // Proses simpan jadwal
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');

        // Update status jadwal
        Route::put('/jadwal/{jadwal}/status', [JadwalController::class, 'updateStatus'])->name('jadwal.updateStatus');
    });

// routes/web.php


Route::prefix('manajer')->name('manajer.')->group(function () {
    Route::put('/opname/{id}/approve', [StokOpnameManajerController::class, 'approve'])
        ->name('opname.approve');
        Route::put('/opname/{id}/reject', [StokOpnameManajerController::class, 'reject'])->name('opname.reject');
});












// ====== STAFF ======
Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/konfirmasi', [StaffController::class, 'index'])->name('konfirmasi');
        Route::get('transaksi/konfirmasi', [StaffController::class, 'konfirmasiList'])->name('transaksi.konfirmasi');

        // Update status transaksi
        Route::put('transaksi/{id}/status', [StaffController::class, 'updateStatus'])->name('transaksi.updateStatus');

        Route::resource('transaksi', StaffController::class)->except(['create', 'store']);

        // ✅ Stok Opname (tanpa prefix tambahan)
        Route::get('/opname', [StokOpnameStaffController::class, 'index'])->name('opname');
        Route::post('/opname/{produkId}', [StokOpnameStaffController::class, 'store'])->name('opname.store');


        // Jadwal
        Route::put('/jadwal/{jadwal}/laporan', [DashboardController::class, 'updateLaporan'])
            ->name('updateLaporan');

          // Perbaiki
        Route::put('/opname/{id}/perbaiki', [StokOpnameStaffController::class, 'perbaiki'])
        ->name('opname.perbaiki');



    });
