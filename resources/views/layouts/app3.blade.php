<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagikan File - {{ config('app.name', 'MyCloud') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .public-container { max-width: 900px; margin-top: 50px; }
        .card-shared { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <nav class="navbar navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="bi bi-cloud-check-fill"></i> {{ config('app.name', 'MyCloud') }}
            </a>
            <span class="navbar-text small text-muted">Akses Publik</span>
        </div>
    </nav>

    <div class="container public-container">
        @yield('content')
    </div>

    <footer class="text-center mt-5 text-muted small">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'MyCloud') }} - Dibagikan Secara Aman</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>