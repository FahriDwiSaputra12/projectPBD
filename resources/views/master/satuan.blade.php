<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Master Satuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Data Master Satuan (Dari View: v_master_satuan)</h1>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="border border-gray-300 p-2">ID Satuan</th>
                    <th class="border border-gray-300 p-2">Nama Satuan</th>
                    <th class="border border-gray-300 p-2">Status Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-2">{{ $row->idsatuan }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->nama_satuan }}</td>
                    <td class="border border-gray-300 p-2 font-semibold text-blue-600">{{ $row->status_satuan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>