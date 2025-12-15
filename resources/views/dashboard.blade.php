@extends('layouts.app')
@section('content')
<div class="row">
<div class="col-md-3">
<div class="card p-3">Total Items<br><h3>{{ $totalItems }}</h3></div>
</div>
<div class="col-md-3">
<div class="card p-3">Total In<br><h3>{{ $totalIn }}</h3></div>
</div>
<div class="col-md-3">
<div class="card p-3">Total Out<br><h3>{{ $totalOut }}</h3></div>
</div>
</div>


<div class="mt-4">
<h5>Low Stock (<=5)</h5>
<table class="table">
<tr><th>Name</th><th>Stock</th></tr>
@foreach($lowStock as $i)
<tr><td>{{ $i->name }}</td><td>{{ $i->stock }}</td></tr>
@endforeach
</table>
</div>
@endsection