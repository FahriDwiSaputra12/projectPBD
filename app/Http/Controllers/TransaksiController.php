<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function pengadaan() {
        $data = DB::table('v_transaksi_pengadaan')->get();
        return view('transaksi.pengadaan', compact('data'));
    }

    public function penjualan() {
        $data = DB::table('v_transaksi_penjualan')->get();
        return view('transaksi.penjualan', compact('data'));
    }

    public function kartuStok() {
        $data = DB::table('v_kartu_stok')->get();
        return view('transaksi.kartu_stok', compact('data'));
    }
}
