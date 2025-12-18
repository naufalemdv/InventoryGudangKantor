@extends('layouts.app')


@section('css')
<link rel="stylesheet" href="{{ asset('css/items.css') }}">
@endsection

@section('content')
<h3>Edit Item</h3>
<form method="POST" action="{{ route('items.update',$item) }}">@csrf @method('PUT')
<div class="mb-3"><label>Name</label><input name="name" class="form-control" value="{{ $item->name }}"></div>
<div class="mb-3"><label>Category</label>
<select name="category_id" class="form-control"><option value="">--</option>@foreach($categories as $c)<option value="{{ $c->id }}" @if($item->category_id == $c->id) selected @endif>{{ $c->name }}</option>@endforeach</select>
</div>
<div class="mb-3"><label>Stock</label><input type="number" name="stock" class="form-control" value="{{ $item->stock }}"></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ $item->description }}</textarea></div>
<button class="btn btn-primary">Update</button>
</form>
@endsection