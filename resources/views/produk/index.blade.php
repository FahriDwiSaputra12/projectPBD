@extends('layouts.app')

@section('judul', 'Katalog Produk')

@section('konten')
<h1>Katalog Produk</h1>

@if ($kategori)
<p>Menyaring kategori: <strong>{{ $kategori }}</strong> —
    <a href="{{ route('katalog.index') }}">tampilkan semua</a>
</p>
@endif

@forelse ($produk as $item)
{{-- memangil komponen dan mengirim variabel $item ke properti $produk --}}
<x-kartu-produk :produk="$item" />
@empty
<p>Belum ada produk pada kategori ini.</p>
@endforelse
@endsection


<table class="w-full border-collapse border border-gray-300">
    <thead>
        <tr class="bg-gray-100">
            <th class="border border-gray-300 p-2">ID</th>
            <th class="border border-gray-300 p-2">Nama Barang</th>
            <th class="border border-gray-300 p-2">Harga</th>
            <th class="border border-gray-300 p-2">Kategori</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produk as $p)
        <tr>
            <td class="border border-gray-300 p-2">{{ $p->id }}</td>
            <td class="border border-gray-300 p-2">{{ $p->nama }}</td>
            <td class="border border-gray-300 p-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
            <td class="border border-gray-300 p-2">{{ $p->kategori }}</td>
        </tr>
        @endforeach
    </tbody>
</table>