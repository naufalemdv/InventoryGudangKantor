<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Dashboard Manager</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h2, h3 {
            margin-bottom: 6px;
        }

        .info {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            margin-bottom: 16px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #f0f0f0;
            text-align: center;
        }

        td {
            vertical-align: top;
        }

        .center {
            text-align: center;
        }

        .success {
            color: #198754;
            font-weight: bold;
        }

        .danger {
            color: #dc3545;
            font-weight: bold;
        }

        .warning {
            color: #856404;
            font-weight: bold;
        }

        hr {
            margin: 12px 0;
        }
    </style>
</head>
<body>

<h2>Laporan Dashboard Manager</h2>

<div class="info">
    <strong>Tanggal Cetak:</strong> {{ $date }}
</div>

<hr>

{{-- ================= SUMMARY ================= --}}
<h3>Ringkasan Stok</h3>

<table>
    <tr>
        <th>Total Items</th>
        <th>Total Stock Masuk</th>
        <th>Total Stock Keluar</th>
        <th>Low Stock</th>
    </tr>
    <tr>
        <td class="center">{{ $totalItems }}</td>
        <td class="center success">{{ $totalIn }}</td>
        <td class="center danger">{{ $totalOut }}</td>
        <td class="center warning">{{ $lowStock->count() }}</td>
    </tr>
</table>

{{-- ================= DETAIL STOCK IN ================= --}}
<h3>Detail Stock Masuk</h3>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nama Item</th>
            <th>Qty</th>
            <th>User</th>
        </tr>
    </thead>
    <tbody>
        @forelse($stockIns as $si)
        <tr>
            <td class="center">{{ $si->created_at->format('d-m-Y') }}</td>
            <td>{{ $si->item->name }}</td>
            <td class="center success">+{{ $si->qty }}</td>
            <td>{{ $si->user->name }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="center">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- ================= DETAIL STOCK OUT ================= --}}
<h3>Detail Stock Keluar</h3>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nama Item</th>
            <th>Qty</th>
            <th>User</th>
        </tr>
    </thead>
    <tbody>
        @forelse($stockOuts as $so)
        <tr>
            <td class="center">{{ $so->created_at->format('d-m-Y') }}</td>
            <td>{{ $so->item->name }}</td>
            <td class="center danger">-{{ $so->qty }}</td>
            <td>{{ $so->user->name }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="center">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- ================= LOW STOCK ================= --}}
<h3>Daftar Item Stok Rendah</h3>

<table>
    <thead>
        <tr>
            <th>Nama Item</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
        @forelse($lowStock as $i)
        <tr>
            <td>{{ $i->name }}</td>
            <td class="center warning">{{ $i->stock }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="2" class="center">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

<hr>

<p style="text-align:center; font-size:10px;">
    © {{ date('Y') }} Office Supplies Management System
</p>

</body>
</html>
