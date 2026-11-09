@extends('layouts.app')

@section('judul', 'Data Master Barang')

@section('konten')
<div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md mt-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Data Master Barang (v_master_barang)</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol Menuju Form Tambah Barang --}}
    <div class="mb-6">
        <a href="{{ route('barang.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition inline-block">
            + Tambah Barang Baru
        </a>
    </div>

    {{-- Tabel Daftar Barang --}}
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100 text-left text-gray-700">
                    <th class="border border-gray-300 p-3">ID Barang</th>
                    <th class="border border-gray-300 p-3">Jenis</th>
                    <th class="border border-gray-300 p-3">Nama Barang</th>
                    <th class="border border-gray-300 p-3">Satuan</th>
                    <th class="border border-gray-300 p-3">Harga</th>
                    <th class="border border-gray-300 p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produk as $p)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-3">{{ $p->idbarang ?? '-' }}</td>
                    <td class="border border-gray-300 p-3">{{ $p->jenis }}</td>
                    <td class="border border-gray-300 p-3">{{ $p->nama_barang ?? $p->nama ?? '-' }}</td>
                    <td class="border border-gray-300 p-3">{{ $p->nama_satuan ?? '-' }}</td>
                    <td class="border border-gray-300 p-3">Rp {{ number_format($p->harga ?? 0, 0, ',', '.') }}</td>
                    <td class="border border-gray-300 p-3 text-center">
                        <form action="{{ route('barang.destroy', $p->idbarang ?? 0) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500">Belum ada data barang.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection