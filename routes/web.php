<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriProdukController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\ForecastController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ForecastKategoriController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\ReturPembelianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LaporanPengeluaranController;
use App\Http\Controllers\LaporanLabaRugiController;
use App\Http\Controllers\AnalisisKeuntunganController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AnalisisTrenController;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/


Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Lupa Password (EMAIL RESET SYSTEM)
|--------------------------------------------------------------------------
*/

// Halaman forgot password
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('forgot.password');

// Kirim email reset link
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('forgot.password');

// Halaman reset password dari email
Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', compact('token'));
})->name('password.reset');

// Proses update password
Route::post('/reset-password', [AuthController::class, 'updatePassword'])
    ->name('password.update');


/*
|--------------------------------------------------------------------------
| SUPERADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('superadmin')
    ->name('superadmin.')
    ->middleware(['web', 'role:superadmin', 'check.active'])
    ->group(function () {

        Route::post('/user/{id}/reset-password', [UserController::class, 'resetPassword'])
            ->name('user.reset');

        Route::put('/user/{id}/status', [UserController::class, 'ubahStatus'])
            ->name('user.status');

        Route::get('/dashboard', [DashboardController::class, 'superadmin'])
            ->name('dashboard');

        
// =======================
// PROFILE
// =======================

Route::prefix('profile')->name('profile.')->group(function () {

    // HALAMAN PROFILE
    Route::get('/', [ProfileController::class, 'index'])
        ->name('index');

    // HALAMAN EDIT BERDASARKAN TYPE
    // contoh:
    // /profile/edit/nama
    // /profile/edit/username
    // /profile/edit/password
    Route::get('/edit/{type}', [ProfileController::class, 'edit'])
        ->name('edit');

    // UPDATE PROFILE BERDASARKAN TYPE
    Route::put('/update/{type}', [ProfileController::class, 'update'])
        ->name('update');

});



Route::get('/log', [ActivityLogController::class, 'index'])
    ->name('log.index')
    ->middleware('superadmin');


    
        // =======================
        // KATEGORI PRODUK
        // =======================
        Route::prefix('kategoriproduk')->name('kategoriproduk.')->group(function () {
            Route::get('/', [KategoriProdukController::class, 'index'])->name('index');
            Route::post('/store', [KategoriProdukController::class, 'store'])->name('store');
            Route::put('/update/{id}', [KategoriProdukController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [KategoriProdukController::class, 'destroy'])->name('delete');
        });

        // =======================
        // PRODUK
        // =======================
        Route::prefix('produk')->name('produk.')->group(function () {

        Route::get('/', [ProdukController::class, 'index'])->name('index');
        Route::get('/create', [ProdukController::class, 'create'])->name('create');
        Route::post('/store', [ProdukController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ProdukController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ProdukController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ProdukController::class, 'destroy'])->name('destroy');

        // SATUAN
        Route::post(
            '/satuan/store',
            [ProdukController::class, 'storeSatuan']
        )->name('satuan.store');

    });

        // =======================
        // SUPPLIER
        // =======================
        Route::prefix('supplier')->name('supplier.')->group(function () {
            Route::get('/', [SupplierController::class, 'index'])->name('index');
            Route::post('/store', [SupplierController::class, 'store'])->name('store');
            Route::get('/edit/{id_supplier}', [SupplierController::class, 'edit'])->name('edit');
            Route::post('/update/{id_supplier}', [SupplierController::class, 'update'])->name('update');
            Route::delete('/delete/{id_supplier}', [SupplierController::class, 'destroy'])->name('destroy');
        });

        // =======================
        // USER
        // =======================
        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::post('/store', [UserController::class, 'store'])->name('store');
            Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('destroy');
        });

        // =======================
        // Cabang
        // =======================

        Route::prefix('cabang')->name('cabang.')->group(function () {
            Route::get('/', [CabangController::class, 'index'])->name('index');
            Route::post('/store', [CabangController::class, 'store'])->name('store');
            Route::put('/update/{id}', [CabangController::class, 'update'])->name('update');
            // Nonaktifkan Cabang (Soft Delete)
            Route::delete('/delete/{id}', [CabangController::class, 'destroy'])->name('delete');
            // Aktifkan Kembali Cabang
            Route::post('/restore/{id}', [CabangController::class, 'restore'])->name('restore');
            Route::get('/stok/{id}', [CabangController::class, 'stok'])->name('stok');
            Route::post('/stok/update-minimum/{id}', [CabangController::class, 'updateMinimum'])
                ->name('stok.updateMinimum');

        });
        
        // =======================
        // PEMBELIAN
        // =======================
Route::get(
    'pembelian/produk-supplier/{id_supplier}',
    [PembelianController::class, 'getProdukBySupplier']
)->name('pembelian.produkSupplier');

Route::resource('pembelian', PembelianController::class);



// =======================
// RETUR PEMBELIAN
// =======================
Route::prefix('retur-pembelian')
    ->name('retur.pembelian.')
    ->group(function () {

        Route::get('/', [ReturPembelianController::class, 'index'])
            ->name('index');

        Route::get('/create/{id}', [ReturPembelianController::class, 'create'])
            ->name('create');

        Route::get('/{id}/pembelian', [ReturPembelianController::class, 'getPembelian']);

        Route::post('/store', [ReturPembelianController::class, 'store'])
            ->name('store');
    });


// =======================
// UPDATE STATUS RETUR
// =======================
Route::post(
    'pembelian/retur/{id}/status',
    [ReturPembelianController::class, 'updateStatus']
)->name('pembelian.retur.status');
    



        // =======================
        // PENJUALAN
        // =======================
        Route::resource('penjualan', PenjualanController::class);
        Route::get('/get-produk-by-cabang/{id}', [PenjualanController::class, 'getProdukByCabang'])
        ->name('penjualan.getProdukByCabang');
        Route::get('/penjualan/struk/{id}', [PenjualanController::class, 'struk'])
        ->name('penjualan.struk');

        // =======================
        // PEMBAYARAN
        // =======================
        Route::get('/penjualan/{id}/pembayaran', 
            [PenjualanController::class, 'pembayaran']
        )->name('penjualan.pembayaran');



     // =======================
    // PENGELUARAN (CRUD)
    // =======================
    Route::resource('pengeluaran', PengeluaranController::class);


            Route::prefix('laporan')->name('laporan.')->group(function () {

        // =======================
        // LAPORAN PEMBELIAN
        // =======================

        Route::get(
            '/LaporanPembelian',
            [LaporanPembelianController::class, 'index']
        )->name('LaporanPembelian');

        // EXPORT PDF
        Route::get(
            '/laporan-pembelian/pdf',
            [LaporanPembelianController::class, 'exportPdf']
        )->name('pembelian.pdf');

        // EXPORT EXCEL
        Route::get(
            '/laporan-pembelian/excel',
            [LaporanPembelianController::class, 'exportExcel']
        )->name('pembelian.excel');


    // =======================
    // LAPORAN PENJUALAN
    // =======================

    Route::get(
        '/LaporanPenjualan',
        [LaporanPenjualanController::class, 'index']
    )->name('LaporanPenjualan');

    // EXPORT PDF PENJUALAN
    Route::get(
        '/laporan-penjualan/pdf',
        [LaporanPenjualanController::class, 'exportPdf']
    )->name('penjualan.pdf');

    // EXPORT EXCEL PENJUALAN
    Route::get(
        '/laporan-penjualan/excel',
        [LaporanPenjualanController::class, 'exportExcel']
    )->name('penjualan.excel');



    // =======================
    // PENGELUARAN
    // =======================
    Route::get(
        '/LaporanPengeluaran',
        [LaporanPengeluaranController::class, 'index']
    )->name('LaporanPengeluaran');

    // EXPORT PDF PENJUALAN
        Route::get(
            '/laporan-pengeluaran/pdf',
            [LaporanPengeluaranController::class, 'exportPdf']
        )->name('pengeluaran.pdf');

    // EXPORT EXCEL PENJUALAN
    Route::get(
        '/laporan-pengeluaran/excel',
        [LaporanPengeluaranController::class, 'exportExcel']
    )->name('pengeluaran.excel');




    // =======================
    // LAPORAN LABA RUGI
    // =======================

    Route::get(
            '/Laporan-labarugi',
            [LaporanLabaRugiController::class, 'index']
        )->name('LaporanLabaRugi');

    });


    
        // =======================
        // ANALISIS
        // =======================
        Route::get(
            '/analisis-keuntungan',
            [AnalisisKeuntunganController::class, 'index']
        )->name('analisis-keuntungan');

        Route::get('/analisis-keuntungan/export-pdf', [AnalisisKeuntunganController::class, 'exportPdf'])
            ->name('analisis-keuntungan.export-pdf');

        Route::get('/analisis-keuntungan/export-excel', [AnalisisKeuntunganController::class, 'exportExcel'])
            ->name('analisis-keuntungan.export-excel');

        Route::get('/analisis-tren', [AnalisisTrenController::class, 'index'])->name('analisis-tren.index');
        Route::get('/analisis-tren/data', [AnalisisTrenController::class, 'data'])->name('analisis-tren.data');

        Route::get('/analisis-permintaan', [ForecastKategoriController::class, 'index']);

        Route::post('/forecast/predict', [ForecastKategoriController::class, 'predict'])
            ->name('forecast.predict');

        // Route::post('/forecast/retrain', [ForecastKategoriController::class, 'retrain'])
        //     ->name('forecast.retrain');
        
        // Route::post('/update-model', [ForecastKategoriController::class, 'updateModel'])
        //     ->name('update.model');
        // Route::get('/riwayat-model', [ForecastKategoriController::class, 'riwayatModel'])
        //     ->name('riwayat.model');
            });


    

 // EXPORT PDF
Route::get(
    '/laporan-labarugi/pdf',
    [LaporanLabaRugiController::class, 'exportPdf']
)->name('superadmin.laporan.labarugi.pdf');


// EXPORT EXCEL
Route::get(
    '/laporan-labarugi/excel',
    [LaporanLabaRugiController::class, 'exportExcel']
)->name('superadmin.laporan.labarugi.excel');







/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['web', 'role:admin', 'check.active'])
    ->group(function () {


        // =======================
        // DASHBOARD
        // =======================
        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');


        // =======================
        // PROFILE (READ ONLY)
        // =======================
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile.index');

            
        // =======================
        // STOK
        // =======================
        Route::get('/stok', [CabangController::class, 'stokSaya'])
            ->name('stok');

        // =======================
        // PRODUK (READ ONLY atau terbatas)
        // =======================
        Route::prefix('produk')->name('produk.')->group(function () {
            Route::get('/', [ProdukController::class, 'index'])->name('index');
            Route::get('/show/{id}', [ProdukController::class, 'show'])->name('show');
        });

        // =======================
        // PEMBELIAN (AUTO CABANG LOGIN)
        // =======================
        Route::get(
            'pembelian/produk-supplier/{id_supplier}',
            [PembelianController::class, 'getProdukBySupplier']
        )->name('pembelian.produkSupplier');

        Route::resource('pembelian', PembelianController::class)
            ->except(['edit', 'update']);

        Route::get('/pembelian/{pembelian}/edit', [PembelianController::class, 'edit'])
            ->name('pembelian.edit');

        Route::put('/pembelian/{pembelian}', [PembelianController::class, 'update'])
            ->name('pembelian.update');

        // =======================
        // RETUR PEMBELIAN (ADMIN)
        // =======================
        Route::prefix('retur-pembelian')
            ->name('retur.pembelian.')
            ->group(function () {

                Route::get('/', [ReturPembelianController::class, 'index'])
                    ->name('index');

                Route::get('/create/{id}', [ReturPembelianController::class, 'create'])
                    ->name('create');

                Route::get('/{id}/pembelian', [ReturPembelianController::class, 'getPembelian']);

                Route::post('/store', [ReturPembelianController::class, 'store'])
                    ->name('store');

                
            });

        
        Route::post('/pembelian/retur/{id}/status', [ReturPembelianController::class, 'updateStatus'])
        ->name('pembelian.retur.status');

        

        // =======================
        // PENJUALAN (AUTO CABANG LOGIN)
        // =======================
        Route::resource('penjualan', PenjualanController::class)
            ->except(['edit', 'update']);

        Route::get('/penjualan/{id}/pembayaran',
            [PenjualanController::class, 'pembayaran']
        )->name('penjualan.pembayaran');


        Route::resource('penjualan', PenjualanController::class);
        Route::get('/get-produk-by-cabang/{id}', [PenjualanController::class, 'getProdukByCabang'])
        ->name('penjualan.getProdukByCabang');
        Route::get('/penjualan/struk/{id}', [PenjualanController::class, 'struk'])
        ->name('penjualan.struk');

        // =======================
        // PENGELUARAN (AUTO CABANG LOGIN)
        // =======================
        Route::resource('pengeluaran', PengeluaranController::class)
            ->except(['show', 'edit', 'update']);
    });


    

/*
|--------------------------------------------------------------------------
| API TAMBAHAN
|--------------------------------------------------------------------------
*/

Route::get('/produk/cari/{kode}', function ($kode) {
    $produk = DB::table('produk')->where('kode_produk', $kode)->first();

    if (!$produk) {
        return response()->json(['status' => false]);
    }

    return response()->json([
        'status' => true,
        'nama_produk' => $produk->nama_produk
    ]);
});


/*
|--------------------------------------------------------------------------
| ROUTE NOTIFIKASI
|--------------------------------------------------------------------------
*/
/*
|------------------------------------------------------------------
| NOTIFIKASI GLOBAL
|------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::prefix('notifikasi')
        ->name('notifikasi.')
        ->group(function () {

            // halaman semua notif
            Route::get(
                '/',
                [NotifikasiController::class, 'index']
            )->name('index');

            // mark as read
            Route::get(
                '/read/{id}',
                [NotifikasiController::class, 'read']
            )->name('read');

            // count unread
            Route::get(
                '/count',
                [NotifikasiController::class, 'count']
            )->name('count');

        });

});