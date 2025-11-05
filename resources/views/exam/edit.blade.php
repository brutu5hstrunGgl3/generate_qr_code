<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  </head>

  <body>
    <!-- ✅ Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
      <div class="container">
        <span class="fw-bold text-danger fs-5">KFC INDONESIA</span>
        <a href="{{ route('exam.index') }}" class="btn btn-outline-danger ms-auto">Kembali</a>
      </div>
    </nav>

    <!-- ✅ Form Edit Ujian -->
    <section class="py-5 bg-light">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
              <div class="card-header bg-danger text-white fw-bold text-center">
                Edit Ujian
              </div>
              <div class="card-body p-4">
                <form action="{{ route('exam.update', $exam->id) }}" method="POST">
                  @csrf
                  @method('PUT')

                  <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Ujian</label>
                    <input type="text" name="title" id="title" 
                      class="form-control @error('title') is-invalid @enderror"
                      value="{{ old('title', $exam->title) }}">
                    @error('title')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="mb-3">
                    <label for="link" class="form-label fw-semibold">Link Google Form</label>
                    <input type="url" name="link" id="link" 
                      class="form-control @error('link') is-invalid @enderror"
                      value="{{ old('link', $exam->link) }}">
                    @error('link')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="text-center mb-3">
                    @if ($exam->qr_code_path && Storage::disk('public')->exists($exam->qr_code_path))
                      <img src="{{ asset('storage/' . $exam->qr_code_path) }}" alt="QR Code" width="150" class="border p-2">
                    @else
                      <p class="text-muted">QR Code belum tersedia</p>
                    @endif
                  </div>

                  <div class="d-grid">
                    <button type="submit" class="btn btn-danger fw-semibold">
                      Simpan Perubahan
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
