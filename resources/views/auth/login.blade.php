@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')

<div class="row justify-content-center">
<div class="col-md-5">
<div class="card shadow-sm">
<div class="card-body">
<h4 class="mb-3 text-center">Login</h4>

<form method="POST" action="{{ route('login.post') }}">
@csrf

<div class="mb-3">
<label>Email</label>
<input class="form-control" name="email" value="{{ old('email') }}">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" class="form-control" name="password">
</div>

<button class="btn btn-primary w-100">Login</button>
</form>

</div>
</div>
</div>
</div>

@endsection
