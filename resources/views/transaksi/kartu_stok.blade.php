<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Stok Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Kartu Stok Barang (View: v_kartu_stok)</h1>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="border border-gray-300 p-2">ID Kartu Stok</th>
                    <th class="border border-gray-300 p-2">Nama Barang</th>
                    <th class="border border-gray-300 p-2">Jenis Transaksi</th>
                    <th class="border border-gray-300 p-2 text-center">Masuk</th>
                    <th class="border border-gray-300 p-2 text-center">Keluar</th>
                    <th class="border border-gray-300 p-2 text-center">Sisa Stok</th>
                    <th class="border border-gray-300 p-2">Tanggal</th>
                    <th class="border border-gray-300 p-2">ID Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-2">{{ $row->idkartu_stok }}</td>
                    <td class="border border-gray-300 p-2 font-medium">{{ $row->nama_barang }}</td>
                    <td class="border border-gray-300 p-2 text-center font-bold">{{ $row->jenis_transaksi }}</td>
                    <td class="border border-gray-300 p-2 text-center text-blue-600">{{ $row->masuk }}</td>
                    <td class="border border-gray-300 p-2 text-center text-red-600">{{ $row->keluar }}</td>
                    <td class="border border-gray-300 p-2 text-center font-bold">{{ $row->stock }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->created_at }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->idtransaksi }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>