<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lihat QR Code - {{ $exam->title }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
      <div class="container">
        <a href="{{ route('exam.index') }}" class="navbar-brand fw-bold text-danger">KFC INDONESIA</a>
        <a href="{{ route('exam.index') }}" class="btn btn-outline-danger btn-sm ms-auto">← Kembali</a>
      </div>
    </nav>

    <div class="container py-5 text-center">
      <h2 class="fw-bold mb-4">QR Code Ujian</h2>

      <!-- Informasi ujian -->
      <div class="card mx-auto shadow-sm border-0 p-4" style="max-width: 500px;">
        <h4 class="fw-bold mb-3 text-danger">{{ $exam->title }}</h4>

        <!-- Tampilkan QR Code -->
        <div class="mb-3">
          {!! QrCode::size(300)->generate($exam->link) !!}
        </div>

        <p class="text-muted small mb-4">
          Scan QR Code di atas untuk membuka link ujian.
        </p>

        <!-- Tombol aksi -->
        <div class="d-flex justify-content-center gap-2">
          <a href="{{ $exam->link }}" target="_blank" class="btn btn-outline-danger">
            Buka Link Ujian
          </a>
         
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="text-white text-center py-3 mt-5" style="background-color:#7B1E10;">
      <div class="container small">
        &copy; 2025 <strong>KFC INDONESIA</strong>. All rights reserved.
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
