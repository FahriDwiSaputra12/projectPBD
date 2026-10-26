<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Master Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Data Master Barang (Dari View: v_master_barang)</h1>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="border border-gray-300 p-2">ID Barang</th>
                    <th class="border border-gray-300 p-2">Jenis</th>
                    <th class="border border-gray-300 p-2">Nama Barang</th>
                    <th class="border border-gray-300 p-2">Satuan</th>
                    <th class="border border-gray-300 p-2">Harga</th>
                    <th class="border border-gray-300 p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-2">{{ $row->idbarang }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->jenis }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->nama_barang }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->nama_satuan }}</td>
                    <td class="border border-gray-300 p-2">Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                    <td class="border border-gray-300 p-2 font-semibold text-blue-600">{{ $row->status_barang }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>