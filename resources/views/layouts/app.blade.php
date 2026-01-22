<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Manager')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Custom hijau (MINIMAL & AMAN) --}}
    <style>
        .bg-green {
            background-color: #198754 !important;
        }

        .btn-green {
            background-color: #198754;
            color: white;
            border: none;
        }

        .btn-green:hover {
            background-color: #157347;
            color: white;
        }

        .card-soft {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,.05);
        }
    </style>
</head>

<body class="bg-light">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg bg-green mb-4">
    <div class="container d-flex justify-content-between">
        <a class="navbar-brand text-white fw-bold" href="{{ route('products.index') }}">
            Product Manager
        </a>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        @endauth
    </div>
</nav>

    {{-- CONTENT (INI YANG SEBELUMNYA HILANG) --}}
    <div class="container mb-5">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
