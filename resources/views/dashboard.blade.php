@extends('layouts.app')
@section('content')

{{-- ================= MANAGER DASHBOARD ================= --}}
@if(auth()->user()->role == 'manager')

<h3 class="mb-4">Dashboard Laporan Manager</h3>

{{-- EXPORT BUTTON --}}
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('dashboard', ['export'=>'pdf']) }}"
       class="btn btn-danger me-2">
        Export PDF
    </a>
</div>

{{-- SUMMARY --}}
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

{{-- TABEL LAPORAN --}}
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
/* BAR CHART */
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

/* DONUT CHART */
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

<div class="row">
    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            Total Items<br><h3>{{ $totalItems }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            Total In<br><h3>{{ $totalIn }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            Total Out<br><h3>{{ $totalOut }}</h3>
        </div>
    </div>
</div>

<div class="mt-4">
    <h5>Low Stock (<=5)</h5>
    <table class="table">
        <tr>
            <th>Name</th>
            <th>Stock</th>
        </tr>
        @foreach($lowStock as $i)
        <tr>
            <td>{{ $i->name }}</td>
            <td>{{ $i->stock }}</td>
        </tr>
        @endforeach
    </table>
</div>

@endif
@endsection
