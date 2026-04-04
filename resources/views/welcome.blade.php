<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'MyCloud') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <style>
            :root {
                --primary-color: #0d6efd;
                --bg-gradient: radial-gradient(circle at top right, #f8f9fa, #dfe3e7);
            }

            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background: var(--bg-gradient);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                overflow-x: hidden;
            }

            /* Navbar Responsiveness */
            .navbar {
                backdrop-filter: blur(10px);
                background: rgba(253, 253, 252, 0.8);
                position: sticky;
                top: 0;
                z-index: 1000;
            }

            /* Hero Section Adjustments */
            .hero-section {
                padding: 60px 0;
                flex: 1;
                display: flex;
                align-items: center;
            }

            .display-4 {
                font-size: clamp(2rem, 5vw, 3.5rem); /* Ukuran font adaptif */
                line-height: 1.2;
            }

            /* Card Features Styling */
            .card-feature {
                border: none;
                border-radius: 24px;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                background: white;
                height: 100%;
                border: 1px solid rgba(0,0,0,0.05);
            }

            .card-feature:hover {
                transform: translateY(-12px);
                box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
            }

            .icon-box {
                width: 50px;
                height: 50px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                margin-bottom: 1.5rem;
            }

            /* Responsivitas Grid Kartu */
            @media (max-width: 991.98px) {
                .hero-section { text-align: center; }
                .hero-content { margin-bottom: 3rem; }
                .d-flex.gap-3 { justify-content: center; }
                .mt-lg-5 { margin-top: 0 !important; } /* Hilangkan offset di mobile */
            }

            @media (max-width: 575.98px) {
                .icon-box { margin: 0 auto 1rem auto; }
                .card-feature { padding: 1.5rem !important; }
                .btn-lg { width: 100%; } /* Tombol full width di HP */
                .d-flex.gap-3 { flex-direction: column; }
            }
        </style>
    </head>
    <body>

        <nav class="navbar navbar-expand-md navbar-light border-bottom shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center fw-bold text-primary" href="#">
                    <i class="bi bi-cloud-check-fill fs-3 me-2"></i>
                    <span>{{ config('app.name', 'MyCloud') }}</span>
                </a>
                
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navGuest">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navGuest">
                    <div class="ms-auto pt-3 pt-md-0 d-flex flex-column flex-md-row gap-2">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">Buka Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill px-4">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">Daftar Akun</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <main class="hero-section">
            <div class="container">
                <div class="row align-items-center g-5">
                    
                    <div class="col-lg-6 hero-content">
                        <div class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">Versi 1.0 Baru Rilis</div>
                        <h1 class="display-4 fw-bold mb-4 text-dark">
                            Kelola Dokumen <br class="d-none d-md-block"> 
                            <span class="text-primary">Lebih Pintar.</span>
                        </h1>
                        <p class="lead text-muted mb-5 px-md-0 px-2">
                            Akses file Anda di mana saja, kapan saja. Dibangun dengan keamanan tingkat tinggi untuk memastikan data Anda tetap milik Anda.
                        </p>
                        
                        <div class="d-flex gap-3 px-2 px-md-0">
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg shadow">Mulai Sekarang <i class="bi bi-arrow-right ms-2"></i></a>
                            <a href="#features" class="btn btn-white btn-lg border bg-white px-4">Lihat Demo</a>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="row g-3 g-md-4">
                            <div class="col-sm-6">
                                <div class="card card-feature p-4 shadow-sm border-0">
                                    <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-folder2-open"></i></div>
                                    <h6 class="fw-bold">Manajemen Folder</h6>
                                    <p class="small text-muted mb-0">Atur dokumen dalam sub-folder tak terbatas.</p>
                                </div>
                            </div>
                            <div class="col-sm-6 mt-md-4">
                                <div class="card card-feature p-4 shadow-sm border-0">
                                    <div class="icon-box bg-success-subtle text-success"><i class="bi bi-share"></i></div>
                                    <h6 class="fw-bold">Berbagi Aman</h6>
                                    <p class="small text-muted mb-0">Token akses unik untuk setiap file yang dibagikan.</p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="card card-feature p-4 shadow-sm border-0">
                                    <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-clipboard-check"></i></div>
                                    <h6 class="fw-bold">Fitur Cut & Paste</h6>
                                    <p class="small text-muted mb-0">Pindahkan item antar folder dengan sangat instan.</p>
                                </div>
                            </div>
                            <div class="col-sm-6 mt-md-4">
                                <div class="card card-feature p-4 shadow-sm border-0">
                                    <div class="icon-box bg-info-subtle text-info"><i class="bi bi-shield-check"></i></div>
                                    <h6 class="fw-bold">Privasi Total</h6>
                                    <p class="small text-muted mb-0">Data Anda tidak akan pernah kami akses secara pribadi.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </main>

        <footer class="py-4 border-top bg-white">
            <div class="container text-center">
                <p class="text-secondary small mb-0">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. Built with Laravel & Bootstrap.
                </p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>