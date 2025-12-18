@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/stock-out.css') }}">
@endsection


@section('content')
<div class="d-flex justify-content-between mb-3">
<h3>Stock Out</h3>
@if(auth()->user()->role == 'admin')
<a href="{{ route('stock_out.create') }}" class="btn btn-primary">Tambah Stock Out</a>
@endif
</div>
<table class="table">
<thead><tr><th>ID</th><th>Item</th><th>Qty</th><th>Requested By</th><th>User</th><th>Date</th></tr></thead>
<tbody>
@foreach($outs as $o)
<tr><td>{{ $o->id }}</td><td>{{ $o->item->name }}</td><td>{{ $o->qty }}</td><td>{{ $o->requested_by }}</td><td>{{ $o->user->name }}</td><td>{{ $o->created_at }}</td></tr>
@endforeach
</tbody>
</table>
{{ $outs->links() }}
@endsection