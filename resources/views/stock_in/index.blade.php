@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/stock-in.css') }}">
@endsection

@section('content')
<div class="d-flex justify-content-between mb-3">
<h3>Stock In</h3>
@if(auth()->user()->role == 'admin')
<a href="{{ route('stock_in.create') }}" class="btn btn-primary">Tambah Stock In</a>
@endif
</div>
<table class="table">
<thead><tr><th>ID</th><th>Item</th><th>Qty</th><th>User</th><th>Date</th></tr></thead>
<tbody>
@foreach($ins as $i)
<tr><td>{{ $i->id }}</td><td>{{ $i->item->name }}</td><td>{{ $i->qty }}</td><td>{{ $i->user->name }}</td><td>{{ $i->created_at }}</td></tr>
@endforeach
</tbody>
</table>
{{ $ins->links() }}
@endsection