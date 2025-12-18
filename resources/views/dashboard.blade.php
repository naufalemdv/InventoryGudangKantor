@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endsection

@section('content')

{{-- ================= MANAGER DASHBOARD ================= --}}
@if(auth()->user()->role == 'manager')

<h3 class="mb-4">Dashboard Laporan Manager</h3>

{{-- EXPORT BUTTON --}}
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('dashboard', ['export'=>'pdf']) }}"
       class="btn btn-danger">
        Export PDF
    </a>
</div>

{{-- SUMMARY CARD --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <small class="text-muted">Total Items</small>
                <h2 class="fw-bold">{{ $totalItems }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <small class="text-muted">Stock Masuk</small>
                <h2 class="fw-bold text-success">{{ $totalIn }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <small class="text-muted">Stock Keluar</small>
                <h2 class="fw-bold text-danger">{{ $totalOut }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <small class="text-muted">Low Stock</small>
                <h2 class="fw-bold text-warning">{{ $lowStock->count() }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- GRAFIK --}}
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">
                Grafik Stock Masuk vs Keluar
            </div>
            <div class="card-body">
                <canvas id="barChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">
                Distribusi Stok
            </div>
            <div class="card-body">
                <canvas id="donutChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ================= DETAIL TRANSAKSI ================= --}}
<div class="row mb-4">

    {{-- STOCK IN --}}
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">
                Detail Stock Masuk
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockIns as $si)
                        <tr>
                            <td>{{ $si->created_at->format('d-m-Y') }}</td>
                            <td>{{ $si->item->name }}</td>
                            <td class="text-success fw-bold">+{{ $si->qty }}</td>
                            <td>{{ $si->user->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Tidak ada data
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- STOCK OUT --}}
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">
                Detail Stock Keluar
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockOuts as $so)
                        <tr>
                            <td>{{ $so->created_at->format('d-m-Y') }}</td>
                            <td>{{ $so->item->name }}</td>
                            <td class="text-danger fw-bold">-{{ $so->qty }}</td>
                            <td>{{ $so->user->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Tidak ada data
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- TABEL LOW STOCK --}}
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">
        Item Stok Rendah
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Item</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStock as $i)
                <tr>
                    <td>{{ $i->name }}</td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            {{ $i->stock }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center text-muted">
                        Tidak ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Stock Masuk', 'Stock Keluar'],
        datasets: [{
            label: 'Jumlah',
            data: [{{ $totalIn }}, {{ $totalOut }}],
            backgroundColor: ['#198754', '#dc3545']
        }]
    }
});

new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Normal Stock', 'Low Stock'],
        datasets: [{
            data: [
                {{ $totalItems - $lowStock->count() }},
                {{ $lowStock->count() }}
            ],
            backgroundColor: ['#0d6efd', '#ffc107']
        }]
    }
});
</script>

{{-- ================= ADMIN DASHBOARD ================= --}}
@else

<h3 class="mb-4">Dashboard</h3>

{{-- SUMMARY CARD --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <small class="text-muted">Total Items</small>
                <h2 class="fw-bold">{{ $totalItems }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <small class="text-muted">Stock Masuk</small>
                <h2 class="fw-bold text-success">{{ $totalIn }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <small class="text-muted">Stock Keluar</small>
                <h2 class="fw-bold text-danger">{{ $totalOut }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <small class="text-muted">Low Stock</small>
                <h2 class="fw-bold text-warning">{{ $lowStock->count() }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- LOW STOCK --}}
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">
        Item Stok Rendah
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Item</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStock as $i)
                <tr>
                    <td>{{ $i->name }}</td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            {{ $i->stock }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center text-muted">
                        Tidak ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endif
@endsection
