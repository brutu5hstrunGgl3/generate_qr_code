<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | KFC Indonesia</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

  <!-- Custom Styles -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }

    .sidebar {
      width: 240px;
      min-height: 100vh;
      background-color: #7B1E10;
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      padding: 20px;
      display: flex;
      flex-direction: column;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 6px;
      transition: all 0.3s ease;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #9B2E2E;
    }

    .main-content {
      margin-left: 260px;
      padding: 40px;
    }

    .logout {
      margin-top: auto;
    }
  </style>
</head>
<body>

  <!-- ✅ Sidebar -->
  <div class="sidebar">
    <h4 class="fw-bold mb-4 text-uppercase">KFC Admin</h4>

    <a href="#" class="active" onclick="loadPage('home')"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="#" onclick="loadPage('berita')"><i class="bi bi-newspaper me-2"></i> Berita</a>
    <a href="#" onclick="loadPage('input')"><i class="bi bi-pencil-square me-2"></i> Tambah Berita</a>

    <hr class="border-light">

    <!-- ✅ Logout -->
    <div class="logout">
     <a href="#"
                    class="btn btn-danger w-100 text-white"  
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit()">
                    <i class="fas fa-sign-out-alt" ></i> Logout
                </a>
                <form id='logout-form' action="{{ route('logout') }}" method="POST">
                    @csrf
                </form>
     
    </div>
  </div>

  <!-- ✅ Main Content -->
  <div class="main-content">
    <div id="content-area">
      <h2 class="fw-bold mb-3">Selamat Datang di Dashboard Admin 🍗</h2>
      <p>Gunakan menu di sisi kiri untuk mengelola konten website KFC Indonesia.</p>
    </div>
  </div>

  <!-- ✅ Script -->
  <script>
    const API_URL = "http://127.0.0.1:8000/api/berita";

    // ===== 🔁 Ganti Halaman =====
    function loadPage(page) {
      const content = document.getElementById('content-area');
      content.innerHTML = '<p>🔄 Memuat data...</p>';

      // === 📊 Dashboard ===
      if (page === 'home') {
        content.innerHTML = `
          <h2 class="fw-bold mb-3">Selamat Datang di Dashboard Admin 🍗</h2>
          <p>Gunakan menu di sisi kiri untuk mengelola konten website KFC Indonesia.</p>
        `;
      }

      // === 📄 HALAMAN LIST BERITA ===
      if (page === 'berita') {
  axios.get(API_URL)
    .then(res => {
      const data = res.data.data || res.data; // <--- perubahan di sini
      let html = `
        <h3 class="fw-bold mb-3"><i class="bi bi-newspaper"></i> Data Berita</h3>
        <table class="table table-bordered">
          <thead class="table-danger">
            <tr>
              <th>#</th>
              <th>Judul</th>
              <th>Deskripsi</th>
              <th>Gambar</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
      `;
      data.forEach((item, i) => {
        html += `
          <tr>
            <td>${i + 1}</td>
            <td>${item.judul}</td>
            <td>${item.deskripsi}</td>
            <td>${item.gambar ? `<img src="${item.gambar}" width="80">` : '-'}</td>
            <td>${item.tanggal}</td>
          </tr>
        `;
      });
      html += '</tbody></table>';
      content.innerHTML = html;
    })
    .catch(err => {
      content.innerHTML = `<div class="alert alert-danger">❌ Gagal memuat data: ${err.message}</div>`;
    });
}


      // === 📝 HALAMAN INPUT BERITA ===
      if (page === 'input') {
        content.innerHTML = `
          <h3 class="fw-bold mb-3"><i class="bi bi-pencil-square"></i> Tambah Berita</h3>
          <form id="form-berita" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">Judul</label>
              <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Tanggal</label>
              <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Upload Gambar</label>
              <input type="file" name="gambar" class="form-control">
            </div>
            <button type="submit" class="btn btn-danger">Simpan</button>
          </form>
        `;

        // === 📨 Submit Form ===
        const form = document.getElementById('form-berita');
        form.addEventListener('submit', async (e) => {
          e.preventDefault();
          const formData = new FormData(form);

          try {
            await axios.post(API_URL, formData, {
              headers: { 'Content-Type': 'multipart/form-data' }
            });
            alert('✅ Data berhasil dikirim!');
            loadPage('berita');
          } catch (err) {
            alert('❌ Gagal mengirim data: ' + err.message);
          }
        });
      }
    }

    // === 🚪 LOGOUT ===
   
  </script>

</body>
</html>
