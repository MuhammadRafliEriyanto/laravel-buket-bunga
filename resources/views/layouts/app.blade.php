<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rizqa Collection')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm custom-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold text-pink fs-4" href="/">🌷 Rizqa Collection</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active-link" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>

                    @auth
                        @if(auth()->user()->role == 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ url('/admin/dashboard') }}">Dashboard Admin</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a></li>
                        @endif
                        <li class="nav-item ms-lg-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm px-3 rounded-pill">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3 rounded-pill me-2">Login</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-pink btn-sm px-3 rounded-pill">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-2" style="padding-top: 30px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-section text-white mt-3">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mb-3" style="max-width: 160px;">
                    <p class="small mb-0">
                        Rizqa Collection 🌸 <br>
                        Jl. Mawar Indah No.12, Tegal <br>
                        Jawa Tengah, Indonesia 52100
                    </p>
                </div>

                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold text-white mb-3">Produk</h6>
                    <ul class="list-unstyled">
                        <li><a href="#produk" class="footer-link">Buket Wisuda</a></li>
                        <li><a href="#produk" class="footer-link">Buket Pasangan</a></li>
                        <li><a href="#produk" class="footer-link">Buket Papan</a></li>
                    </ul>
                </div>

                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold text-white mb-3">Sumber Daya</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-link">Blog</a></li>
                        <li><a href="#" class="footer-link">Panduan & Tutorial</a></li>
                        <li><a href="#" class="footer-link">Pusat Bantuan</a></li>
                    </ul>
                </div>

                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold text-white mb-3">Cobalah Hari Ini</h6>
                    <p class="small">
                        Tambahkan keindahan bunga dalam setiap momen spesial Anda 💐
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm rounded-pill px-4 fw-semibold shadow-sm">
                        Mulai Sekarang
                    </a>
                </div>
            </div>

            <hr class="border-light">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-center text-md-start">
                <div class="text-light">
                    © {{ date('Y') }} Rizqa Collection. All Rights Reserved.
                </div>
                <div class="mt-2 mt-md-0">
                    <a href="#" class="footer-link me-3">Terms & Privacy</a>
                    <a href="#" class="footer-link me-3">Security</a>
                    <a href="#" class="footer-link">Status</a>
                </div>
            </div>
        </div>
    </footer>

<script>
    window.addEventListener("scroll", function() {
        const navbar = document.querySelector(".custom-navbar");
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
