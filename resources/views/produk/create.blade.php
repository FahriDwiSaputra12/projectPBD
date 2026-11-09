@extends('layouts.app')

@section('judul', 'Tambah Barang')

@section('konten')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Form Tambah Barang Baru</h1>

    <form action="{{ route('barang.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block font-medium text-gray-700">Jenis Barang (Karakter, cth: A/B):</label>
            <input type="text" name="jenis" maxlength="1" required class="w-full border border-gray-300 rounded p-2 mt-1">
        </div>

        <div>
            <label class="block font-medium text-gray-700">Nama Barang:</label>
            <input type="text" name="nama" required class="w-full border border-gray-300 rounded p-2 mt-1">
        </div>

        <div>
            <label class="block font-medium text-gray-700">Satuan:</label>
            <select name="idsatuan" required class="w-full border border-gray-300 rounded p-2 mt-1">
                <option value="">Pilih Satuan</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->idsatuan }}">{{ $s->nama_satuan }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium text-gray-700">Harga (Angka):</label>
            <input type="number" name="harga" required class="w-full border border-gray-300 rounded p-2 mt-1">
        </div>

        <div class="flex justify-end space-x-2 pt-4">
            <a href="{{ route('barang.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</div>
@endsection