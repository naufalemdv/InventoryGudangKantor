@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
<div class="card-body">
<h3>Login</h3>
<form method="POST" action="{{ route('login.post') }}">@csrf
<div class="mb-3"><label>Email</label><input class="form-control" name="email" value="{{ old('email') }}"></div>
<div class="mb-3"><label>Password</label><input type="password" class="form-control" name="password"></div>
<button class="btn btn-primary">Login</button>
</form>
</div>
</div>
</div>
</div>
@endsection