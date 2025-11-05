<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Carousel 0.9s</title>

    <!--  Bootstrap CSS harus sebelum style custom -->
    
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  </head>

  <body> <!--  body harus dibuka sebelum isi konten -->

  <!--  Navbar -->
  
  <!--  Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
  <div class="container">
    <!-- Logo & Brand -->
    <span class="bs-danger-text-emphasis">KFC INDONESIA</span>
    <!-- Button untuk toggle di layar kecil -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu navigasi -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link active fw-semibold" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold" href="#">About</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Services
          </a>
          <ul class="dropdown-menu shadow-sm border-0">
            <li><a class="dropdown-item" href="#">Web Development</a></li>
            <li><a class="dropdown-item" href="#">Design</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Support</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold" href="#">Contact</a>
        </li>
         <li class="nav-item">
          <a class="nav-link fw-semibold" href="{{ route('exam.index') }}">Generate Qr-code</a>
        </li>
      </ul>

      <!-- Form pencarian -->
      <form class="d-flex ms-lg-3 mt-3 mt-lg-0" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-danger" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

  <!--  Carousel dengan jeda 0.9 detik -->
  <div id="carouselExampleSlidesOnly" 
       class="carousel slide" 
       data-bs-ride="carousel" 
       data-bs-interval="2000">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ asset('img/4.jpg') }}" class="d-block w-100" alt="Slide 1">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('img/2.jpg') }}" class="d-block w-100" alt="Slide 2">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('img/3.jpg') }}" class="d-block w-100" alt="Slide 3">
      </div>
    </div>
  </div>

<!-- section -->
<!-- Section Berita / Informasi -->
<section class="py-5 bg-light" id="berita">
  <div class="container">
    <!-- Judul Section -->
    <div class="text-center mb-5">
      <h2 class="fw-bold">Produk dan Promosi Terbaru </h2>
      
      <hr class="mx-auto" style="width:80px; height:3px; background-color:#9B2E2E; border: none;">
    </div>

    <!-- Berita -->
    <div class="row g-4">
      <!-- Berita 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <img src="{{ asset('img/1.jpg') }}" class="card-img-top" alt="Berita 1">
          <div class="card-body">
            <small class="text-danger fw-semibold d-block mb-2">30 Oktober 2025</small>
            <h5 class="card-title fw-bold">Peluncuran Website Baru</h5>
            <p class="card-text text-muted">Kami dengan bangga meluncurkan tampilan baru website resmi yang lebih cepat, responsif, dan informatif untuk semua pengguna.</p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-outline-danger w-100">Baca Selengkapnya</a>
          </div>
        </div>
      </div>

      <!-- Berita 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <img src="{{ asset('img/3.jpg') }}" class="card-img-top" alt="Berita 2">
          <div class="card-body">
            <small class="text-danger fw-semibold d-block mb-2">25 Oktober 2025</small>
            <h5 class="card-title fw-bold">Pelatihan Digital Marketing</h5>
            <p class="card-text text-muted">Pendaftaran pelatihan digital marketing kini telah dibuka bagi masyarakat umum. Daftar sekarang dan tingkatkan keahlian Anda!</p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-outline-danger w-100">Baca Selengkapnya</a>
          </div>
        </div>
      </div>

      <!-- Berita 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <img src="{{ asset('img/2.jpg') }}" class="card-img-top" alt="Berita 3">
          <div class="card-body">
            <small class="text-danger fw-semibold d-block mb-2">20 Oktober 2025</small>
            <h5 class="card-title fw-bold">Penghargaan Website Publik Terbaik</h5>
            <p class="card-text text-muted">Website kami meraih penghargaan sebagai salah satu portal informasi publik terbaik tahun 2025. Terima kasih atas dukungannya!</p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-outline-danger w-100">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Tombol Lihat Semua -->
    <div class="text-center mt-5">
      <a href="#" class="btn btn-danger"px-5 py-2 fw-semibold shadow-sm">Lihat Semua Berita</a>
    </div>
  </div>
</section>

<!--  Footer -->
<footer class="text-white pt-5 pb-4" style="background-color:#7B1E10;">
  <div class="container">
    <div class="row gy-4">
      
      <!-- Kolom 1: Logo & Deskripsi -->
      <div class="col-lg-4 col-md-6">
        <h5 class="fw-bold mb-3 text-uppercase">Website Kami</h5>
        <p class="text-white">
          Kami menyediakan informasi terkini, berita terbaru, dan layanan terbaik untuk masyarakat. 
          Komitmen kami adalah memberikan akses informasi yang cepat, akurat, dan terpercaya.
        </p>
        <div class="d-flex gap-3 mt-3">
          <a href="#" class="text-light fs-5"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-light fs-5"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-light fs-5"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="text-light fs-5"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

      <!-- Kolom 2: Tautan Navigasi -->
      <div class="col-lg-2 col-md-6">
        <h6 class="fw-bold mb-3 text-uppercase">Navigasi</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white text-decoration-none">Home</a></li>
          <li><a href="#" class="text-white text-decoration-none">Tentang Kami</a></li>
          <li><a href="#" class="text-white text-decoration-none">Berita</a></li>
          <li><a href="#" class="text-white text-decoration-none">Kontak</a></li>
        </ul>
      </div>

      <!-- Kolom 3: Kontak -->
      <div class="col-lg-3 col-md-6">
        <h6 class="fw-bold mb-3 text-uppercase">Kontak Kami</h6>
        <ul class="list-unstyled text-white">
          <li><i class="bi bi-geo-alt-fill text-primary me-2"></i>Jl. Merdeka No. 123, Jakarta</li>
          <li><i class="bi bi-telephone-fill text-primary me-2"></i>(021) 555-1234</li>
          <li><i class="bi bi-envelope-fill text-primary me-2"></i>info@websitekami.com</li>
        </ul>
      </div>

      <!-- Kolom 4: Newsletter -->
      <div class="col-lg-3 col-md-6" >
        <h6 class="fw-bold mb-3 text-uppercase">Berlangganan</h6>
        <p class="text-white">Dapatkan berita terbaru langsung ke email Anda.</p>
        <form class="d-flex">
          <input type="email" class="form-control me-2" placeholder="Masukkan email" required>
          <button class="btn btn-danger">Kirim</button>
        </form>
      </div>
    </div>

    <!-- Garis pemisah -->
    <hr class="mt-5 mb-3 border-light">

    <!-- Copyright -->
    <div class="text-center text-white small">
      &copy; 2025 <span class="text-white fw-semibold">Website Kami</span>. All rights reserved.
    </div>
  </div>
</footer>


  <!--  Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
