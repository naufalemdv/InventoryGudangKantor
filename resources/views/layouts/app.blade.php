<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Office Supplies Management</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Custom Style --}}
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f6fa;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: .5px;
        }

        .nav-link {
            font-weight: 500;
        }

        .card {
            border-radius: 12px;
        }

        .card-header {
            font-weight: 600;
        }

        footer {
            font-size: .85rem;
            color: #6c757d;
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Office Supplies
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            {{-- LEFT MENU --}}
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('items.index') }}">
                            Items
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('stock_in.index') }}">
                            Stock In
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('stock_out.index') }}">
                            Stock Out
                        </a>
                    </li>
                @endauth
            </ul>

            {{-- RIGHT MENU --}}
            <ul class="navbar-nav ms-auto align-items-center">
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                @else
                    <li class="nav-item me-3 text-muted small">
                        {{ auth()->user()->name }}
                        <span class="badge bg-secondary ms-1">
                            {{ auth()->user()->role }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm">
                                Logout
                            </button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

{{-- CONTENT --}}
<div class="container py-4">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

{{-- FOOTER --}}
<footer class="text-center py-3">
    © {{ date('Y') }} Office Supplies Management System
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
