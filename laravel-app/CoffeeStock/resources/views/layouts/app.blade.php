<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeStock - @yield('title')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bs-body-bg: #1a1a1a;
            --bs-body-color: #ffffff;
            --primary: #6f42c1;
            --secondary: #8b6bb7;
        }

        body {
            background-color: #0f0f0f;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            min-height: 100vh;
            width: 240px;
            background: linear-gradient(180deg, #1a1a1a 0%, #0f0f0f 100%);
            border-right: 1px solid #333;
            padding-top: 20px;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #333;
            margin-bottom: 20px;
        }

        .sidebar-brand h5 {
            color: #6f42c1;
            margin: 0;
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #ffffff;
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
            margin: 5px 0;
        }

        .nav-link:hover {
            color: #6f42c1;
            background-color: rgba(111, 66, 193, 0.1);
            border-left-color: #6f42c1;
        }

        .nav-link.active {
            color: #6f42c1;
            background-color: rgba(111, 66, 193, 0.15);
            border-left-color: #6f42c1;
        }

        .topbar {
            height: 70px;
            background: #1a1a1a;
            border-bottom: 1px solid #333;
            margin-left: 240px;
            display: flex;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .topbar-brand {
            font-size: 1.2rem;
            font-weight: 600;
            color: #ffffff;
        }

        .topbar-divider {
            border-right: 1px solid #333;
            margin: 0 15px;
            height: 40px;
        }

        .user-info {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6f42c1, #8b6bb7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .content-wrapper {
            margin-left: 240px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
        }

        .card {
            background-color: #1a1a1a;
            border: 1px solid #333;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(111, 66, 193, 0.2);
            border-color: #6f42c1;
        }

        .card-header {
            background-color: rgba(111, 66, 193, 0.1);
            border-bottom: 1px solid #333;
            color: #ffffff;
        }

        .btn-primary {
            background-color: #6f42c1;
            border-color: #6f42c1;
        }

        .btn-primary:hover {
            background-color: #8b6bb7;
            border-color: #8b6bb7;
        }

        .table {
            color: #ffffff;
        }

        .table-dark {
            background-color: #1a1a1a;
            border-color: #333;
        }

        .table tbody tr {
            border-bottom: 1px solid #333;
        }

        .table tbody tr:hover {
            background-color: rgba(111, 66, 193, 0.1);
        }

        .table tbody td {
            color: #ffffff;
        }

        .table thead th {
            background-color: rgba(111, 66, 193, 0.15);
            border-bottom: 1px solid #333;
            color: #ffffff;
            font-weight: 600;
        }

        .table-striped tbody tr td {
            color: #ffffff;
        }

        .alert {
            border: none;
            border-radius: 8px;
            color: #ffffff;
        }

        .alert-success {
            background-color: rgba(23, 162, 84, 0.15);
            border-left: 4px solid #17a254;
            color: #86efac;
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.15);
            border-left: 4px solid #dc3545;
            color: #f87171;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #ffffff;
        }

        p, span, div, li, td, th {
            color: #ffffff;
        }

        a {
            color: #6f42c1;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a:hover {
            color: #8b6bb7;
            text-decoration: underline;
        }

        .form-check-input {
            background-color: #0f0f0f;
            border-color: #333;
        }

        .form-check-input:checked {
            background-color: #6f42c1;
            border-color: #6f42c1;
        }

        .form-control {
            background-color: #0f0f0f;
            border: 1px solid #333;
            color: #ffffff;
        }

        .form-control:focus {
            background-color: #0f0f0f;
            border-color: #6f42c1;
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25);
        }

        .form-select {
            background-color: #0f0f0f;
            border: 1px solid #333;
            color: #ffffff;
        }

        .form-select:focus {
            border-color: #6f42c1;
            box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content-wrapper {
                margin-left: 0;
            }

            .topbar {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="fas fa-coffee me-2" style="color: #d4a574;"></i>CoffeeStock</h5>
        </div>

        <nav class="nav flex-column">
            <a class="nav-link @routeIs('dashboard') active @endrouteIs" href="{{ route('dashboard') }}">
                <i class="fas fa-dashboard me-2"></i> Dashboard
            </a>
            <a class="nav-link @routeIs('bahan-bakus.*') active @endrouteIs" href="{{ route('bahan-bakus.index') }}">
                <i class="fas fa-boxes me-2"></i> Bahan Baku
            </a>
            <a class="nav-link @routeIs('transaksi-stoks.*') active @endrouteIs" href="{{ route('transaksi-stoks.index') }}">
                <i class="fas fa-exchange-alt me-2"></i> Transaksi Stok
            </a>
        </nav>
    </div>

    <!-- Topbar -->
    <div class="topbar">
        <span class="topbar-brand">CoffeeStock Admin</span>
        <div class="topbar-divider"></div>
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <small class="d-block text-muted">Logged in as</small>
                <small class="d-block">{{ auth()->user()->name }}</small>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Content -->
    <div class="content-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><strong>Ada kesalahan!</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

