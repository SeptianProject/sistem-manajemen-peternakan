<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Etalase Produk') - LivestockID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-body-tertiary">
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('store.index') }}">Livestock<span class="text-success">ID</span></a>
            <div class="d-flex align-items-center gap-3">
                <a class="btn btn-outline-success btn-sm" href="{{ route('store.index') }}">Etalase</a>
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('store.cart') }}">
                    <i class="bi bi-bag"></i> Keranjang{{ isset($cartCount) ? ' ('.$cartCount.')' : '' }}
                </a>
                @auth
                    <a class="btn btn-success btn-sm" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="btn btn-link btn-sm text-decoration-none" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>

</html>
