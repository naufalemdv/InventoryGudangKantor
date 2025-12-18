@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/items.css') }}">
@endsection

@section('content')
<h3>Tambah Item</h3>
<form method="POST" action="{{ route('items.store') }}">@csrf
<div class="mb-3"><label>Name</label><input name="name" class="form-control"></div>
<div class="mb-3"><label>Category</label>
<select name="category_id" class="form-control"><option value="">--</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
</div>
<div class="mb-3"><label>Stock</label><input type="number" name="stock" class="form-control" value="0"></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
<button class="btn btn-primary">Simpan</button>
</form>
@endsection