@extends('layouts.app')

@section('title', 'Rizqa Collection - Buket Bunga')

@section('content')
<!-- 🌸 Hero Section -->
<section class="hero-section text-center text-white d-flex align-items-center justify-content-center">
    <div class="overlay"></div>
    <div class="content position-relative z-2">
        <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">
            Selamat Datang di <span class="text-pink">Rizqa Collection</span>
        </h1>
        <p class="lead mb-4 animate__animated animate__fadeInUp">
            Temukan rangkaian bunga cantik untuk setiap momen spesial Anda 🌷
        </p>
        <div class="d-flex justify-content-center gap-3 animate__animated animate__fadeInUp">
            <a href="{{ route('register') }}" class="btn btn-pink btn-lg shadow">✨ Daftar Sekarang</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg shadow">🔑 Login</a>
        </div>
    </div>
</section>

<!-- 🌼 About Section -->
<section id="tentang" class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-pink">Kenapa Memilih Kami?</h2>
        <p class="text-muted">Kami berkomitmen memberikan pelayanan dan produk terbaik untuk Anda.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4 fade-in-up">
            <div class="card border-0 shadow h-100 text-center p-4 card-hover about-card">
                <img src="https://images.unsplash.com/photo-1526045612212-70caf35c14df?auto=format&fit=crop&w=120&q=80" 
                     class="mx-auto mb-3 rounded-circle shadow-sm card-img-hover" alt="Produk">
                <h5 class="text-pink fw-bold">Produk Berkualitas</h5>
                <p class="text-muted">Bunga segar dan dirangkai dengan penuh cinta untuk setiap pesanan Anda.</p>
            </div>
        </div>

        <div class="col-md-4 fade-in-up">
            <div class="card border-0 shadow h-100 text-center p-4 card-hover about-card">
                <img src="https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=120&q=80" 
                     class="mx-auto mb-3 rounded-circle shadow-sm card-img-hover" alt="Pengiriman">
                <h5 class="text-pink fw-bold">Pengiriman Cepat</h5>
                <p class="text-muted">Pesanan Anda dikirim dengan cepat, aman, dan tepat waktu.</p>
            </div>
        </div>

        <div class="col-md-4 fade-in-up">
            <div class="card border-0 shadow h-100 text-center p-4 card-hover about-card">
                <img src="https://images.unsplash.com/photo-1526045431048-3c7b0fd03e3e?auto=format&fit=crop&w=120&q=80" 
                     class="mx-auto mb-3 rounded-circle shadow-sm card-img-hover" alt="Layanan">
                <h5 class="text-pink fw-bold">Layanan Ramah</h5>
                <p class="text-muted">Tim kami siap membantu Anda dengan sepenuh hati, 24/7.</p>
            </div>
        </div>
    </div>
</section>
    
<script>
document.addEventListener('DOMContentLoaded', () => {
    const faders = document.querySelectorAll('.fade-in-up');

    const appearOptions = { threshold: 0.3 };

    const appearOnScroll = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        });
    }, appearOptions);

    faders.forEach(fader => appearOnScroll.observe(fader));
});
</script>


<!-- 🌸 Gallery Section with Categories -->
<section id="produk" class="bg-light py-4">
    <div class="container text-center">
        <h2 class="fw-bold text-pink mb-4">Galeri Buket</h2>
        <p class="text-muted mb-5">Pilih kategori untuk melihat koleksi buket spesial kami 🌷</p>

        <!-- Tabs for Categories -->
        <ul class="nav nav-pills justify-content-center mb-4" id="categoryTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="wisuda-tab" data-bs-toggle="pill" data-bs-target="#wisuda" type="button" role="tab">Wisuda 🎓</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="anniv-tab" data-bs-toggle="pill" data-bs-target="#anniv" type="button" role="tab">Anniversary 💕</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pasangan-tab" data-bs-toggle="pill" data-bs-target="#pasangan" type="button" role="tab">Pasangan 💐</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="papan-tab" data-bs-toggle="pill" data-bs-target="#papan" type="button" role="tab">Buket Papan 🎀</button>
            </li>
        </ul>

        <!-- Tab Contents -->
        <div class="tab-content" id="categoryTabsContent">
            <!-- Wisuda -->
            <div class="tab-pane fade show active" id="wisuda" role="tabpanel">
                <div class="row g-4">
                    @foreach([
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us=',
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us=',
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us='
                    ] as $index => $img)
                        <div class="col-md-4">
                            <img src="{{ $img }}" class="img-fluid rounded-3 shadow-sm hover-zoom gallery-img" alt="Buket Wisuda {{ $index + 1 }}" data-bs-toggle="modal" data-bs-target="#galleryModal" data-img="{{ $img }}" data-title="Buket Wisuda {{ $index + 1 }}">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Anniversary -->
            <div class="tab-pane fade" id="anniv" role="tabpanel">
                <div class="row g-4">
                    @foreach([
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us=',
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us=',
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us='
                    ] as $index => $img)
                        <div class="col-md-4">
                            <img src="{{ $img }}" class="img-fluid rounded-3 shadow-sm hover-zoom gallery-img" alt="Buket Anniversary {{ $index + 1 }}" data-bs-toggle="modal" data-bs-target="#galleryModal" data-img="{{ $img }}" data-title="Buket Anniversary {{ $index + 1 }}">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pasangan -->
            <div class="tab-pane fade" id="pasangan" role="tabpanel">
                <div class="row g-4">
                    @foreach([
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us=',
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us=',
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us='
                    ] as $index => $img)
                        <div class="col-md-4">
                            <img src="{{ $img }}" class="img-fluid rounded-3 shadow-sm hover-zoom gallery-img" alt="Buket Pasangan {{ $index + 1 }}" data-bs-toggle="modal" data-bs-target="#galleryModal" data-img="{{ $img }}" data-title="Buket Pasangan {{ $index + 1 }}">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Buket Papan -->
            <div class="tab-pane fade" id="papan" role="tabpanel">
                <div class="row g-4">
                    @foreach([
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us=',
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us=',
                        'https://media.istockphoto.com/id/1097305598/id/foto/apakah-anda-kira-dia-bunga-liar.jpg?s=612x612&w=0&k=20&c=M_kiMJpu4pcKVoenuozvdDk17kyAuvIIE4h2rRZZ6Us='
                    ] as $index => $img)
                        <div class="col-md-4">
                            <img src="{{ $img }}" class="img-fluid rounded-3 shadow-sm hover-zoom gallery-img" alt="Buket Papan {{ $index + 1 }}" data-bs-toggle="modal" data-bs-target="#galleryModal" data-img="{{ $img }}" data-title="Buket Papan {{ $index + 1 }}">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal for Image Preview -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-light border-0 rounded-4 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title text-pink" id="galleryModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Preview" class="img-fluid rounded-4 shadow-sm">
            </div>
        </div>
    </div>
</div>

<!-- Script for Modal -->
<script>
    const galleryModal = document.getElementById('galleryModal');
    galleryModal.addEventListener('show.bs.modal', function (event) {
        const img = event.relatedTarget;
        const modalImg = galleryModal.querySelector('#modalImage');
        const modalTitle = galleryModal.querySelector('.modal-title');
        modalImg.src = img.getAttribute('data-img');
        modalTitle.textContent = img.getAttribute('data-title');
    });
</script>

@endsection
