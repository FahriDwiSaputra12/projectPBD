@extends('layouts.app')

@section('judul', 'Data Master Satuan')

@section('konten')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md mt-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Data Master Satuan (v_master_satuan)</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Tambah Satuan dengan Pilihan Status --}}
    <form action="{{ route('satuan.store') }}" method="POST" class="mb-6 flex items-center gap-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
        @csrf
        <input type="text" name="nama_satuan" placeholder="Nama Satuan Baru (cth: Pack)" required 
            class="border border-gray-300 rounded px-3 py-2 w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        
        <select name="status" required class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Pilih Status</option>
            <option value="1">Aktif</option>
            <option value="0">Tidak Aktif</option>
        </select>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-medium transition">
            + Tambah Satuan
        </button>
    </form>

    {{-- Tabel Data Satuan --}}
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100 text-left text-gray-700">
                    <th class="border border-gray-300 p-3">ID Satuan</th>
                    <th class="border border-gray-300 p-3">Nama Satuan</th>
                    <th class="border border-gray-300 p-3">Status Satuan</th>
                    <th class="border border-gray-300 p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($satuan as $s)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-3">{{ $s->idsatuan }}</td>
                    <td class="border border-gray-300 p-3">{{ $s->nama_satuan }}</td>
                    <td class="border border-gray-300 p-3 font-semibold text-blue-600">{{ $s->status_satuan }}</td>
                    <td class="border border-gray-300 p-3 text-center">
                        <form action="{{ route('satuan.destroy', $s->idsatuan) }}" method="POST" onsubmit="return confirm('Hapus satuan ini?')">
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
                    <td colspan="4" class="text-center p-4 text-gray-500">Belum ada data satuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection