<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Master Vendor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Data Master Vendor (Dari View: v_master_vendor)</h1>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="border border-gray-300 p-2">ID Vendor</th>
                    <th class="border border-gray-300 p-2">Nama Vendor</th>
                    <th class="border border-gray-300 p-2">Badan Hukum</th>
                    <th class="border border-gray-300 p-2">Status Vendor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-2">{{ $row->idvendor }}</td>
                    <td class="border border-gray-300 p-2">{{ $row->nama_vendor }}</td>
                    <td class="border border-gray-300 p-2 text-center">{{ $row->badan_hukum }}</td>
                    <td class="border border-gray-300 p-2 font-semibold text-green-600">{{ $row->status_vendor }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>