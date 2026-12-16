<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') — {{ config('app.name') }}</title>

    <!-- Bootstrap 5 via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">

<div class="container" style="max-width: 440px">
    <div class="text-center mb-4">
        <a href="{{ route('home') }}" class="text-decoration-none text-dark fs-4 fw-bold">🎮 Patch Note Tracker</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            {{ $slot }}
        </div>
    </div>

    <p class="text-center small mt-3 mb-0">
        <a href="{{ route('home') }}" class="text-muted text-decoration-none">&larr; Kembali ke beranda</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
