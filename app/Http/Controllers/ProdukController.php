<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    // ==========================================
    // 1. CRUD MASTER BARANG
    // ==========================================
    public function indexBarang(): View
    {
        $produk = DB::table('v_master_barang')->get();
        return view('produk.index', compact('produk'));
    }

    public function createBarang(): View
    {
        $satuan = DB::table('v_master_satuan')->get();
        return view('produk.create', compact('satuan'));
    }

    public function storeBarang(Request $request)
    {
        $request->validate([
            'jenis' => 'required|max:1',
            'nama' => 'required|max:45',
            'idsatuan' => 'required|integer',
            'harga' => 'required|integer',
        ]);

        DB::table('barang')->insert([
            'jenis' => $request->jenis,
            'nama' => $request->nama,
            'idsatuan' => $request->idsatuan,
            'status' => 1,
            'harga' => $request->harga,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan!');
    }

    public function destroyBarang($id)
    {
        DB::table('barang')->where('idbarang', $id)->delete();
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus!');
    }


    // ==========================================
    // 2. CRUD MASTER SATUAN
    // ==========================================
    public function indexSatuan(): View
    {
        $satuan = DB::table('v_master_satuan')->get();
        return view('master.satuan', compact('satuan'));
    }

    public function storeSatuan(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|max:45',
            'status' => 'required|integer',
        ]);

        DB::table('satuan')->insert([
            'nama_satuan' => $request->nama_satuan,
            'status' => $request->status
        ]);

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil ditambahkan!');
    }

    public function destroySatuan($id)
    {
        DB::table('satuan')->where('idsatuan', $id)->delete();
        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil dihapus!');
    }


    // ==========================================
    // 3. CRUD MASTER VENDOR
    // ==========================================
    public function indexVendor(): View
    {
        $data = DB::table('v_master_vendor')->get();
        return view('master.vendor', compact('data'));
    }

    public function storeVendor(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|max:100',
            'badan_hukum' => 'required|max:1',
            'status' => 'required|max:1',
        ]);

        DB::table('vendor')->insert([
            'nama_vendor' => $request->nama_vendor,
            'badan_hukum' => $request->badan_hukum,
            'status' => $request->status,
        ]);

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil ditambahkan!');
    }

    public function destroyVendor($id)
    {
        DB::table('vendor')->where('idvendor', $id)->delete();
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil dihapus!');
    }


    // ==========================================
    // 4. CRUD MASTER ROLE
    // ==========================================
    public function indexRole(): View
    {
        $role = DB::table('v_master_role')->get();
        return view('master.role', compact('role'));
    }

    public function storeRole(Request $request)
    {
        $request->validate(['nama_role' => 'required|max:50']);

        DB::table('role')->insert([
            'nama_role' => $request->nama_role,
        ]);

        return redirect()->route('role.index')->with('success', 'Role berhasil ditambahkan!');
    }

    public function destroyRole($id)
    {
        DB::table('role')->where('idrole', $id)->delete();
        return redirect()->route('role.index')->with('success', 'Role berhasil dihapus!');
    }


    // ==========================================
    // 5. CRUD MASTER USER
    // ==========================================
    public function indexUser(): View
    {
        $user = DB::table('v_master_user')->get();
        $role = DB::table('v_master_role')->get();
        return view('master.user', compact('user', 'role'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'username' => 'required|max:50|unique:user,username',
            'password' => 'required|min:4',
            'idrole' => 'required|integer',
        ]);

        DB::table('user')->insert([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'idrole' => $request->idrole,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function destroyUser($id)
    {
        DB::table('user')->where('iduser', $id)->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus!');
    }

// ==========================================
    // 6. CRUD MASTER MARGIN
    // ==========================================
    public function indexMargin(): View
    {
        $margin = DB::table('v_master_margin')->get();
        $user = DB::table('user')->get(); // Pastikan baris ini ada
        return view('master.margin', compact('margin', 'user')); // Pastikan 'user' disertakan di sini
    }

    public function storeMargin(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric',
            'status' => 'required|integer',
        ]);

        DB::table('margin_penjualan')->insert([
            'persen' => $request->persen,
            'status' => $request->status,
            'iduser' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('margin.index')->with('success', 'Margin berhasil ditambahkan!');
    }

    public function destroyMargin($id)
    {
        DB::table('margin_penjualan')->where('idmargin_penjualan', $id)->delete();
        return redirect()->route('margin.index')->with('success', 'Margin berhasil dihapus!');
    }
} 