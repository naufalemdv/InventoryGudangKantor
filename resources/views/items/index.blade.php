@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/items.css') }}">
@endsection

@section('content')
<div class="d-flex justify-content-between mb-3">
<h3>Items</h3>
@if(auth()->user()->role == 'admin')
<a href="{{ route('items.create') }}" class="btn btn-primary">Tambah Item</a>
@endif
</div>
<table class="table">
<thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Stock</th><th>Aksi</th></tr></thead>
<tbody>
@foreach($items as $it)
<tr>
<td>{{ $it->id }}</td>
<td>{{ $it->name }}</td>
<td>{{ $it->category->name ?? '-' }}</td>
<td>{{ $it->stock }}</td>
<td>
@if(auth()->user()->role == 'admin')
<a href="{{ route('items.edit', $it) }}" class="btn btn-sm btn-secondary">Edit</a>
<form method="POST" action="{{ route('items.destroy',$it) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
@endif
</td>
</tr>
@endforeach
</tbody>
</table>
{{ $items->links() }}
@endsection