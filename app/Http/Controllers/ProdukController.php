<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB; // Wajib ditambahkan untuk memanggil database

class ProdukController extends Controller
{
    /** Menampilkan seluruh produk dari SQL View v_master_barang. */
    public function index(Request $request): View
    {
        Log::info('[2] CONTROLLER mulai memproses dari database view v_master_barang');
        $kategori = $request->query('kategori');

        // Mengambil data dari SQL View v_master_barang
        $query = DB::table('v_master_barang');

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $data = $query->get();

        Log::info('[3] CONTROLLER selesai, meneruskan ke VIEW', ['jumlah' => count($data)]);

        // Mengirim data ke view produk.index (atau sesuaikan dengan folder view Anda)
        return view('produk.index', [
            'produk' => $data,
            'kategori' => $kategori,
        ]);
    }

    /** Menampilkan satu produk berdasarkan id dari v_master_barang. */
    public function show(int $id): View
    {
        $item = DB::table('v_master_barang')->where('id', $id)->first();
        
        abort_if($item === null, 404, 'Produk tidak ditemukan.');
        
        return view('produk.show', ['produk' => $item]);
    }

    /** Menampilkan produk berdasarkan kategori tertentu. */
    public function byKategori(string $nama): View
    {
        $data = DB::table('v_master_barang')->where('kategori', $nama)->get();

        return view('produk.index', [
            'produk' => $data,
            'kategori' => $nama,
        ]);
    }
}