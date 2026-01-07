<?php
$produk = $_GET['produk'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Checkout</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="checkout">
  <h2>Produk Ditambahkan</h2>
  <p>Anda memilih:</p>
  <h3><?= htmlspecialchars($produk); ?></h3>

  <a class="btn" href="index.php">Kembali ke Home</a>
</div>

</body>
</html>
