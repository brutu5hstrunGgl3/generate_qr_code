<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Ujian - Generate QR Code</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  </head>

  <body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container">
      <span class="bs-danger-text-emphasis fw-bold fs-5">KFC INDONESIA</span>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item"><a class="nav-link fw-semibold" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold" href="#">About</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold active" href="{{ route('exam.index') }}">Generate QR Code</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Carousel -->
  <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ asset('img/1.jpg') }}" class="d-block w-100" alt="Slide 1">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('img/2.jpg') }}" class="d-block w-100" alt="Slide 2">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('img/3.jpg') }}" class="d-block w-100" alt="Slide 3">
      </div>
    </div>
  </div>

  <!-- Section daftar ujian -->
  <section class="py-5 bg-light" id="exams">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Daftar Ujian & QR Code</h2>
        <hr class="mx-auto" style="width:80px; height:3px; background-color:#9B2E2E; border: none;">
      </div>

      <!-- Pesan sukses -->
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- Tombol tambah ujian -->
      <div class="text-end mb-4">
        <a href="{{ route('exam.create') }}" class="btn btn-danger shadow-sm">
          + Tambah Ujian
        </a>
      </div>

      <!-- Tabel daftar ujian -->
      <div class="table-responsive bg-white rounded shadow-sm p-3">
        <table class="table table-hover align-middle">
          <thead class="table-danger text-center">
            <tr>
              <th>#</th>
              <th>Judul Ujian</th>
              <th>QR Code</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($exams as $exam)
              <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $exam->title }}</td>

                <td class="text-center">
                  {!! QrCode::size(100)->generate($exam->link) !!}
                  <p class="text-muted small">Preview QR</p>
                </td>

                <td class="text-center">
                  <a href="{{ route('exam.qr', $exam->id) }}" class="btn btn-sm btn-outline-danger">Lihat</a>

                  <!-- 🔥 Tombol Delete -->
                  <form action="{{ route('exams.destroy', $exam->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus ujian ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-dark">
                      Hapus
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">Belum ada ujian yang dibuat.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="text-white pt-5 pb-4" style="background-color:#7B1E10;">
    <div class="container text-center small">
      &copy; 2025 <strong>KFC INDONESIA</strong>. All rights reserved.
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
