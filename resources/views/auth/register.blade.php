@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
<div class="card-body">
<h3>Register (default role: manager)</h3>
<form method="POST" action="{{ route('register.post') }}">@csrf
<div class="mb-3"><label>Name</label><input class="form-control" name="name" value="{{ old('name') }}"></div>
<div class="mb-3"><label>Email</label><input class="form-control" name="email" value="{{ old('email') }}"></div>
<div class="mb-3"><label>Password</label><input type="password" class="form-control" name="password"></div>
<button class="btn btn-primary">Register</button>
</form>
</div>
</div>
</div>
</div>
@endsection