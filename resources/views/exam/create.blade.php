<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Ujian Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  </head>

  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
      <div class="container">
        <span class="fw-bold text-danger fs-5">KFC INDONESIA</span>
        <a href="{{ route('exam.index') }}" class="btn btn-outline-danger ms-auto">Kembali</a>
      </div>
    </nav>

    <!-- Form Buat Ujian -->
    <section class="py-5 bg-light">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
              <div class="card-header bg-danger text-white fw-bold text-center">
                Tambah Ujian Baru
              </div>
              <div class="card-body p-4">
                <form action="{{ route('exam.store') }}" method="POST">
                  @csrf

                  <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Ujian</label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                      value="{{ old('title') }}" placeholder="Contoh: Ujian Matematika Kelas 12">
                    @error('title')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="mb-3">
                    <label for="link" class="form-label fw-semibold">Link Google Form</label>
                    <input type="url" name="link" id="link" class="form-control @error('link') is-invalid @enderror"
                      value="{{ old('link') }}" placeholder="https://forms.gle/...">
                    @error('link')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="d-grid">
                    <button type="submit" class="btn btn-danger fw-semibold">
                      Simpan & Generate QR Code
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="text-center text-white py-3" style="background-color:#7B1E10;">
      <small>&copy; 2025 <strong>KFC INDONESIA</strong>. All rights reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
