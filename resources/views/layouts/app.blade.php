<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>@yield('judul', 'Latihan MVC')</title>
 <style>
 body { font-family: system-ui, sans-serif; margin: 0; background: #f7f7f9; color: #222; }
 header { background: #1f4e79; color: #fff; padding: 16px 24px; }
 main { max-width: 880px; margin: 24px auto; padding: 0 16px; }
 .kartu { background: #fff; border: 1px solid #e2e5ea; border-radius: 8px;
 padding: 14px 16px; margin-bottom: 10px; }
 .harga { color: #1f4e79; font-weight: 700; }
 a { color: #1f4e79; }
 </style>
</head>
<body>
 <header><strong>TokoKita — Latihan MVC</strong></header>
 <main>
 @yield('konten')
 </main>
</body>
</html>
