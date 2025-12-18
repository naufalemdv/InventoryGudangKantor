@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('css/stock-out.css') }}">
@endsection


@section('content')
<h3>Tambah Stock Out</h3>
<form method="POST" action="{{ route('stock_out.store') }}">@csrf
<div class="mb-3"><label>Item</label>
<select name="item_id" class="form-control">@foreach($items as $it)<option value="{{ $it->id }}">{{ $it->name }} ({{ $it->stock }})</option>@endforeach</select>
</div>
<div class="mb-3"><label>Qty</label><input type="number" name="qty" class="form-control" value="1"></div>
<div class="mb-3"><label>Requested By (nama karyawan)</label><input name="requested_by" class="form-control"></div>
<div class="mb-3"><label>Note</label><textarea name="note" class="form-control"></textarea></div>
<button class="btn btn-primary">Simpan</button>
</form>
@endsection