@extends('layouts.app')

@section('judul', 'Data Master Vendor')

@section('konten')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md mt-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Data Master Vendor (Dari View: v_master_vendor)</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Tambah Vendor --}}
    <form action="{{ route('vendor.store') }}" method="POST" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
        @csrf
        <input type="text" name="nama_vendor" placeholder="Nama Vendor" required 
            class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        
        <select name="badan_hukum" required class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Pilih Badan Hukum</option>
            <option value="Y">Ya (Y)</option>
            <option value="N">Tidak (N)</option>
        </select>

        <select name="status" required class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Pilih Status</option>
            <option value="A">Aktif (A)</option>
            <option value="T">Tidak Aktif (T)</option>
        </select>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-medium transition">
            Tambah Vendor
        </button>
    </form>

    {{-- Tabel Daftar Vendor --}}
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100 text-left text-gray-700">
                    <th class="border border-gray-300 p-3">ID Vendor</th>
                    <th class="border border-gray-300 p-3">Nama Vendor</th>
                    <th class="border border-gray-300 p-3">Badan Hukum</th>
                    <th class="border border-gray-300 p-3">Status Vendor</th>
                    <th class="border border-gray-300 p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-3">{{ $row->idvendor }}</td>
                    <td class="border border-gray-300 p-3">{{ $row->nama_vendor }}</td>
                    <td class="border border-gray-300 p-3">{{ $row->badan_hukum }}</td>
                    <td class="border border-gray-300 p-3 font-semibold text-blue-600">{{ $row->status_vendor ?? $row->status }}</td>
                    <td class="border border-gray-300 p-3 text-center">
                        <form action="{{ route('vendor.destroy', $row->idvendor) }}" method="POST" onsubmit="return confirm('Hapus vendor ini?')">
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
                    <td colspan="5" class="text-center p-4 text-gray-500">Belum ada data vendor.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection