<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\ProdukController;
Route::get('/katalog', function (Request $request) {
 Log::info('[1] ROUTER menerima permintaan', ['uri' => $request->path()]);
 return app(ProdukController::class)->index($request);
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