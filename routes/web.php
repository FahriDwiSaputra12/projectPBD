<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthPageController;
use App\Http\Controllers\ProdukController;

Route::get('/', function () {
    return view('welcome');
});

// (a) Routing paling sederhana: mengembalikan teks langsung
Route::get('/halo', function () {
 return 'Halo, ini respons langsung dari closure.';
});
// (b) Routing dengan parameter dinamis
Route::get('/halo/{nama}', function (string $nama) {
 return "Halo, {$nama}!";
});
// (c) Routing dengan parameter opsional dan nilai bawaan
Route::get('/produk/{kategori?}', function (?string $kategori = 'semua') {
 return "Menampilkan produk kategori: {$kategori}";
});


Route::get('/katalog', function (Request $request) {
 Log::info('[1] ROUTER menerima permintaan', ['uri' => $request->path()]);
 return app(ProdukController::class)->indexBarang($request);
})->name('katalog.index');

Route::get('/katalog/{id}', [ProdukController::class, 'show'])->name('katalog.show')
 ->whereNumber('id');

 Route::get('/katalog/kategori/{nama}', [ProdukController::class,  'byKategori']) 
->name('katalog.kategori');




use App\Http\Controllers\MasterController;
use App\Http\Controllers\TransaksiController;

// Route Data Master (6 View Master)
Route::get('/master/role', [MasterController::class, 'role']);
Route::get('/master/user', [MasterController::class, 'user']);
Route::get('/master/margin', [MasterController::class, 'margin']);
Route::get('/master/satuan', [MasterController::class, 'satuan']);
Route::get('/master/vendor', [MasterController::class, 'vendor']);
Route::get('/master/barang', [MasterController::class, 'barang']);

// Route Data Transaksi & Lainnya
Route::get('/transaksi/pengadaan', [TransaksiController::class, 'pengadaan']);
Route::get('/transaksi/penjualan', [TransaksiController::class, 'penjualan']);
Route::get('/transaksi/kartu-stok', [TransaksiController::class, 'kartuStok']);



// Rute Master Barang (CRUD lengkap + View v_master_barang)
Route::get('/master/barang', [ProdukController::class, 'indexBarang'])->name('barang.index');
Route::get('/master/barang/create', [ProdukController::class, 'createBarang'])->name('barang.create');
Route::post('/master/barang', [ProdukController::class, 'storeBarang'])->name('barang.store');
Route::delete('/master/barang/{id}', [ProdukController::class, 'destroyBarang'])->name('barang.destroy');

// Rute Master Satuan (CRUD lengkap + View v_master_satuan)
Route::get('/master/satuan', [ProdukController::class, 'indexSatuan'])->name('satuan.index');
Route::post('/master/satuan', [ProdukController::class, 'storeSatuan'])->name('satuan.store');
Route::delete('/master/satuan/{id}', [ProdukController::class, 'destroySatuan'])->name('satuan.destroy');

// Rute Master Vendor (CRUD lengkap + View v_master_vendor)
Route::get('/master/vendor', [ProdukController::class, 'indexVendor'])->name('vendor.index');
Route::post('/master/vendor', [ProdukController::class, 'storeVendor'])->name('vendor.store');
Route::delete('/master/vendor/{id}', [ProdukController::class, 'destroyVendor'])->name('vendor.destroy');

// Role Routes
Route::get('/master/role', [ProdukController::class, 'indexRole'])->name('role.index');
Route::post('/master/role', [ProdukController::class, 'storeRole'])->name('role.store');
Route::delete('/master/role/{id}', [ProdukController::class, 'destroyRole'])->name('role.destroy');

// User Routes
Route::get('/master/user', [ProdukController::class, 'indexUser'])->name('user.index');
Route::post('/master/user', [ProdukController::class, 'storeUser'])->name('user.store');
Route::delete('/master/user/{id}', [ProdukController::class, 'destroyUser'])->name('user.destroy');

// Margin Routes
Route::get('/master/margin', [ProdukController::class, 'indexMargin'])->name('margin.index');
Route::post('/master/margin', [ProdukController::class, 'storeMargin'])->name('margin.store');
Route::delete('/master/margin/{id}', [ProdukController::class, 'destroyMargin'])->name('margin.destroy');

