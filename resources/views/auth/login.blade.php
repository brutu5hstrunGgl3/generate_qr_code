<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | KFC Indonesia</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <style>
    body {
      background: linear-gradient(135deg, #7B1E10, #9B2E2E);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-card {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 420px;
      padding: 2rem;
      text-align: center;
    }

    .login-card img {
      width: 120px;
      margin-bottom: 1.5rem;
    }

    .form-control {
      border-radius: 8px;
      border: 1px solid #ddd;
      padding: 10px;
    }

    .form-control:focus {
      border-color: #9B2E2E;
      box-shadow: 0 0 5px rgba(155, 46, 46, 0.4);
    }

    .btn-brown-red {
      background-color: #7B1E10;
      color: #fff;
      border: none;
      font-weight: 600;
      padding: 10px 0;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .btn-brown-red:hover {
      background-color: #9B2E2E;
      color: #fff;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <!-- Logo di Tengah -->
    <img src="{{ asset('img/logo.jpg') }}" alt="KFC Logo">

     <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
     @csrf
      <div class="mb-3 text-start">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" id="email" placeholder="Masukkan email anda" required>
      </div>

      <div class="mb-3 text-start">
        <label for="password" class="form-label fw-semibold">Password</label>
        <input type="password"  name="password" class="form-control" id="password" placeholder="Masukkan password" required>
      </div>

      <div class="d-grid mt-4">
        <button type="submit" class="btn btn-brown-red">Login</button>
      </div>

      <p class="text-center mt-3 text-muted">
        Belum punya akun? <a href="#">Daftar</a>
      </p>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
