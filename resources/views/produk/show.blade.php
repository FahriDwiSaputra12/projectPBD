@extends('layouts.app')
@section('judul', $produk['nama'])
@section('konten')
 <p><a href="{{ route('katalog.index') }}">&larr; Kembali ke katalog</a></p>
 <div class="kartu">
 <h1>{{ $produk['nama'] }}</h1>
 <p class="harga">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</p>
 <p>Kategori: {{ $produk['kategori'] }}</p>
 </div>
@endsection