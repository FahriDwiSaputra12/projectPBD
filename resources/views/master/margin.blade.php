<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Master Margin Penjualan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Data Master Margin (Dari View: v_master_margin)</h1>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="border border-gray-300 p-2">ID Margin</th>
                    <th class="border border-gray-300 p-2">Persen (%)</th>
                    <th class="border border-gray-300 p-2">Status Margin</th>
                    <th class="border border-gray-300 p-2">Diubah Oleh</th>
                    <th class="border border-gray-300 p-2">Updated At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-2">{{ $row->idmargin_penjualan }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->persen }}%</td>
                    <td class="border border-gray-300 p-2 font-semibold text-green-600">{{ $row->status_margin }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->diubah_oleh }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->updated_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>