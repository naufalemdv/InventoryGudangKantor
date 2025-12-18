@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/stock-in.css') }}">
@endsection

@section('content')
<h3>Tambah Stock In</h3>
<form method="POST" action="{{ route('stock_in.store') }}">@csrf
<div class="mb-3"><label>Item</label>
<select name="item_id" class="form-control">@foreach($items as $it)<option value="{{ $it->id }}">{{ $it->name }} ({{ $it->stock }})</option>@endforeach</select>
</div>
<div class="mb-3"><label>Qty</label><input type="number" name="qty" class="form-control" value="1"></div>
<div class="mb-3"><label>Note</label><textarea name="note" class="form-control"></textarea></div>
<button class="btn btn-primary">Simpan</button>
</form>
@endsection