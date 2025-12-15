<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Office Supplies</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
<div class="container">
<a class="navbar-brand" href="{{ route('dashboard') }}">Office Supplies</a>
<div class="collapse navbar-collapse">
<ul class="navbar-nav me-auto">
@auth
<li class="nav-item"><a class="nav-link" href="{{ route('items.index') }}">Items</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('stock_in.index') }}">Stock In</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('stock_out.index') }}">Stock Out</a></li>
@endauth
</ul>
<ul class="navbar-nav ms-auto">
@guest
<li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
@else
<li class="nav-item"><span class="nav-link">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span></li>
<li class="nav-item">
<form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-link nav-link">Logout</button></form>
</li>
@endguest
</ul>
</div>
</div>
</nav>
<div class="container mt-4">
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
@yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>