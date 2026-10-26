<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class MasterController extends Controller
{
    public function role() {
        $data = DB::table('v_master_role')->get();
        return view('master.role', compact('data'));
    }

    public function user() {
        $data = DB::table('v_master_user')->get();
        return view('master.user', compact('data'));
    }

    public function margin() {
        $data = DB::table('v_master_margin')->get();
        return view('master.margin', compact('data'));
    }

    public function satuan() {
        $data = DB::table('v_master_satuan')->get();
        return view('master.satuan', compact('data'));
    }

    public function vendor() {
        $data = DB::table('v_master_vendor')->get();
        return view('master.vendor', compact('data'));
    }

    public function barang() {
        $data = DB::table('v_master_barang')->get();
        return view('master.barang', compact('data'));
    }
}