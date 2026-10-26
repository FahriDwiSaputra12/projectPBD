<div>
    <!-- When there is no desire, all things are at peace. - Laozi -->
</div>

{{-- Deklarasi properti yang akan diterima oleh komponen ini --}}
@props(['produk'])

{{-- Struktur HTML kartu produk --}}
<div class="kartu">
    <a href="{{ route('katalog.show', $produk['id']) }}">{{ $produk['nama'] }}</a><br>
    <span class="harga">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</span>
    <small>&middot; {{ $produk['kategori'] }}</small>
</div>