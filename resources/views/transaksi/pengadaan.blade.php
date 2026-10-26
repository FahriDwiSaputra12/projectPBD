<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi Pengadaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Data Transaksi Pengadaan (View: v_transaksi_pengadaan)</h1>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="border border-gray-300 p-2">ID Pengadaan</th>
                    <th class="border border-gray-300 p-2">Timestamp</th>
                    <th class="border border-gray-300 p-2">Nama Vendor</th>
                    <th class="border border-gray-300 p-2">Kasir / Admin</th>
                    <th class="border border-gray-300 p-2">Subtotal</th>
                    <th class="border border-gray-300 p-2">PPN</th>
                    <th class="border border-gray-300 p-2">Total Nilai</th>
                    <th class="border border-gray-300 p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-2">{{ $row->idpengadaan }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->timestamp }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->nama_vendor }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->kasir_admin }}</td>
                    <td class="border border-gray-300 p-2">Rp {{ number_format($row->subtotal_nilai, 0, ',', '.') }}</td>
                    <td class="border border-gray-300 p-2">Rp {{ number_format($row->ppn, 0, ',', '.') }}</td>
                    <td class="border border-gray-300 p-2 font-bold">Rp {{ number_format($row->total_nilai, 0, ',', '.') }}</td>
                    <td class="border border-gray-300 p-2 text-center font-semibold text-blue-600">{{ $row->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>