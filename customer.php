<?php
include 'dashboard.php';

// contoh ambil produk unggulan
$query = mysqli_query($koneksi, "SELECT * FROM produk LIMIT 3");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Toko Bunga | Make U Dream</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
  <h2>🌸 Make U Dream</h2>
  <div>
    <a href="index.php">Home</a>
    <a href="produk.php">Produk</a>
  </div>
</nav>

<section class="hero">
  <h1>Selamat Datang di Toko Bunga Kami</h1>
  <p>Buket cantik untuk momen spesial Anda</p>
  <a href="#produk" class="btn">Mulai Belanja</a>
</section>

<section class="produk" id="produk">
  <h2>Produk Unggulan</h2>

  <div class="produk-grid">
    <?php while ($p = mysqli_fetch_assoc($query)): ?>
    <div class="card">
      <img src="<?= $p['gambar']; ?>">
      <h3><?= $p['nama_produk']; ?></h3>
      <p>Rp <?= number_format($p['harga']); ?></p>
      <a class="btn" href="beli.php?id=<?= $p['id_produk']; ?>">
        Beli Sekarang
      </a>
    </div>
    <?php endwhile; ?>

    <div class="card promo">
      <h3>🎉 Diskon Spesial</h3>
      <h1>Cashback 20%</h1>
      <a class="btn" href="produk.php">Dapatkan Sekarang</a>
    </div>
  </div>
</section>

<footer>
  © 2025 Make U Dream
</footer>

</body>
</html>
