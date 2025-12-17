<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Dashboard Manager</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 { margin-bottom: 5px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background: #f0f0f0;
        }
    </style>
</head>
<body>

<h2>Laporan Dashboard Manager</h2>
<p>Tanggal cetak: {{ $date }}</p>

<hr>

<table>
    <tr>
        <th>Total Items</th>
        <th>Stock Masuk</th>
        <th>Stock Keluar</th>
        <th>Low Stock</th>
    </tr>
    <tr>
        <td align="center">{{ $totalItems }}</td>
        <td align="center">{{ $totalIn }}</td>
        <td align="center">{{ $totalOut }}</td>
        <td align="center">{{ $lowStock->count() }}</td>
    </tr>
</table>

<h3>Daftar Item Stok Rendah</h3>

<table>
    <thead>
        <tr>
            <th>Nama Item</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
        @foreach($lowStock as $i)
        <tr>
            <td>{{ $i->name }}</td>
            <td align="center">{{ $i->stock }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
