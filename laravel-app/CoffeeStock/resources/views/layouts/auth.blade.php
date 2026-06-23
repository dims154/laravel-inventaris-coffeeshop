<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeStock - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #ffffff;
        }

        .auth-container {
            width: 100%;
            max-width: 450px;
            padding: 15px;
        }

        .card {
            background-color: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .card-body {
            padding: 40px;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .brand-icon {
            font-size: 3rem;
            color: #d4a574;
            margin-bottom: 10px;
        }

        .brand-title {
            font-size: 2rem;
            font-weight: 700;
            color: #6f42c1;
            margin: 0;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            color: #888;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .form-label {
            color: #ffffff;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control {
            background-color: #0f0f0f;
            border: 1px solid #333;
            color: #ffffff;
            padding: 12px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: #0f0f0f;
            border-color: #6f42c1;
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25);
        }

        .form-control::placeholder {
            color: #666;
        }

        .form-check-input {
            background-color: #0f0f0f;
            border: 1px solid #333;
        }

        .form-check-input:checked {
            background-color: #6f42c1;
            border-color: #6f42c1;
        }

        .form-check-label {
            color: #ffffff;
            margin-left: 8px;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #6f42c1;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #8b6bb7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.4);
        }

        .auth-link {
            color: #6f42c1;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .auth-link:hover {
            color: #8b6bb7;
            text-decoration: underline;
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #333;
            color: #888;
            font-size: 0.85rem;
        }

        .invalid-feedback {
            color: #f87171;
            font-size: 0.85rem;
            display: block;
            margin-top: 5px;
        }

        .alert {
            border: none;
            border-radius: 8px;
            border-left: 4px solid;
        }

        .alert-success {
            background-color: rgba(23, 162, 84, 0.15);
            border-left-color: #17a254;
            color: #86efac;
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.15);
            border-left-color: #dc3545;
            color: #f87171;
        }

        .btn-close-white {
            filter: brightness(0.8);
        }
    </style>
</head>
<body>
    <div class="auth-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="brand-header">
                    <div class="brand-icon"><i class="fas fa-coffee"></i></div>
                    <h1 class="brand-title">CoffeeStock</h1>
                    <p class="brand-subtitle">@yield('subtitle', 'Sistem Manajemen Stok')</p>
                </div>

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
        </div>

        <div class="auth-footer">
            &copy; {{ date('Y') }} CoffeeStock. Semua hak cipta dilindungi.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
