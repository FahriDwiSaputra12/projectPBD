@extends('layouts.app')

@section('judul', 'Data Master Margin Penjualan')

@section('konten')
<div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md mt-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Data Master Margin (v_master_margin)</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Tambah Margin dengan Dropdown User --}}
    <form action="{{ route('margin.store') }}" method="POST" class="mb-6 flex flex-wrap items-center gap-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
        @csrf
        <input type="number" step="0.01" name="persen" placeholder="Persen Margin (cth: 15)" required 
            class="border border-gray-300 rounded px-3 py-2 w-1/4 focus:outline-none focus:ring-2 focus:ring-blue-500">
        
        <select name="status" required class="border border-gray-300 rounded px-3 py-2 w-1/4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Pilih Status</option>
            <option value="1">Aktif</option>
            <option value="0">Non-Aktif</option>
        </select>

        {{-- Dropdown Pilihan User / Admin --}}
        <select name="iduser" required class="border border-gray-300 rounded px-3 py-2 w-1/4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Pilih User / Admin</option>
            @foreach($user as $u)
                <option value="{{ $u->iduser }}">{{ $u->username }}</option>
            @endforeach
        </select>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-medium transition">
            + Tambah Margin
        </button>
    </form>

    {{-- Tabel Data Margin --}}
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100 text-left text-gray-700">
                    <th class="border border-gray-300 p-3">ID Margin</th>
                    <th class="border border-gray-300 p-3">Persen (%)</th>
                    <th class="border border-gray-300 p-3">Status Margin</th>
                    <th class="border border-gray-300 p-3">Diubah Oleh</th>
                    <th class="border border-gray-300 p-3">Updated At</th>
                    <th class="border border-gray-300 p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($margin as $row)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-3">{{ $row->idmargin_penjualan }}</td>
                    <td class="border border-gray-300 p-3">{{ $row->persen }}%</td>
                    <td class="border border-gray-300 p-3 font-semibold {{ $row->status_margin == 'Aktif' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $row->status_margin }}
                    </td>
                    <td class="border border-gray-300 p-3">{{ $row->diubah_oleh ?? '-' }}</td>
                    <td class="border border-gray-300 p-3">{{ $row->updated_at }}</td>
                    <td class="border border-gray-300 p-3 text-center">
                        <form action="{{ route('margin.destroy', $row->idmargin_penjualan) }}" method="POST" onsubmit="return confirm('Hapus margin ini?')">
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
                    <td colspan="6" class="text-center p-4 text-gray-500">Belum ada data margin.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection