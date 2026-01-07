<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>🌸 Seger Florist | Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="dist/css/adminlte.css">
<link rel="stylesheet" href="dist/css/login-flower.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="login-page">

<div class="login-wrapper">

  <!-- LEFT PROMO -->
  <div class="login-left d-none d-lg-flex">
    <h1>Seger Florist 🌷</h1>
    <p>
      Kami menyediakan rangkaian bunga segar untuk setiap momen spesial Anda.  
      Masuk ke sistem untuk mengelola pesanan, stok, dan pelanggan dengan mudah.
    </p>
    <p><i>“Fresh flowers, fresh moments.”</i></p>
  </div>

  <!-- RIGHT LOGIN -->
  <div class="login-right">
    <div class="login-box">

      <div class="login-logo text-pink">
       Dream Flowers For You
      </div>

      <div class="card">
        <div class="card-body login-card-body">

          <p class="login-box-msg">Login ke Website</p>

          <form action="proses_login.php" method="post">

            <div class="input-group mb-3">
              <input type="text" class="form-control" name="txtUsername" placeholder="Username" required>
              <div class="input-group-text">
                <i class="bi bi-person-fill"></i>
              </div>
            </div>

            <div class="input-group mb-3">
              <input type="password" class="form-control" name="txtPassword" placeholder="Password" required>
              <div class="input-group-text">
                <i class="bi bi-lock-fill"></i>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-8">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox">
                  <label class="form-check-label">Remember Me</label>
                </div>
              </div>
              <div class="col-4">
                <button type="submit" class="btn btn-flower w-100">
                  Login
                </button>
              </div>
            </div>
          </form>

          <!-- SOCIAL LOGIN -->
          <div class="social-login text-center mb-3">
            <p>- atau -</p>
            <a href="#" class="btn btn-primary w-100 mb-2">
              <i class="bi bi-facebook me-2"></i> Login Facebook
            </a>
            <a href="#" class="btn btn-danger w-100">
              <i class="bi bi-google me-2"></i> Login Google
            </a>
          </div>

          <p class="text-center">
            <a href="#">Lupa password?</a>
          </p>

          <div class="footer-text">
            © 2026 Seger Florist. All rights reserved.
          </div>

        </div>
      </div>

    </div>
  </div>

</div>

<script src="dist/js/adminlte.js"></script>
</body>
</html>
