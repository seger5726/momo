<?php
include 'koneksi.php';

/* =========================
   TOTAL PRODUK
========================= */
$q_produk   = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tbl_produk");
$d_produk   = mysqli_fetch_assoc($q_produk);
$jml_produk = $d_produk['total'] ?? 0;

/* =========================
   TOTAL CUSTOMER
========================= */
$q_customer   = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tbl_customer");
$d_customer   = mysqli_fetch_assoc($q_customer);
$jml_customer = $d_customer['total'] ?? 0;

/* =========================
   TOTAL TRANSAKSI
========================= */
$q_transaksi   = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tbl_transaksi");
$d_transaksi   = mysqli_fetch_assoc($q_transaksi);
$jml_transaksi = $d_transaksi['total'] ?? 0;
/* =========================
   TRANSAKSI TERBARU (DASHBOARD)
========================= */
$q_transaksi_terbaru = mysqli_query(
  $koneksi,
  "SELECT 
     t.tanggal,
     c.nama_customer,
     t.total_harga,
     t.status_transaksi
   FROM tbl_transaksi t
   JOIN tbl_customer c 
     ON t.id_customer = c.id_customer
   ORDER BY t.tanggal DESC
   LIMIT 5"
);

/* =========================
   TOTAL PENJUALAN
========================= */
$q_penjualan = mysqli_query(
  $koneksi,
  "SELECT SUM(total_harga) AS total FROM tbl_transaksi"
);
$d_penjualan     = mysqli_fetch_assoc($q_penjualan);
$total_penjualan = $d_penjualan['total'] ?? 0;
?>

<main class="app-main">
<link rel="stylesheet" href="dist/css/custom.css">

  <!-- ================= HEADER ================= -->
  <div class="app-content-header mb-3">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="mb-4">
          <h3 class="fw-bold">Selamat Datang 🌸</h3>
          <p class="text-muted mb-0">
            Ringkasan aktivitas toko bunga hari ini
          </p>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end mb-0">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Make You Dream</li>
          </ol>
        </div>

      </div>
    </div>
  </div>

  <!-- ================= CONTENT ================= -->
  <div class="app-content">
    <div class="container-fluid">

      <!-- ================= INFO BOX ================= -->
      <div class="row mb-4">

        <div class="col-md-3 col-sm-6">
          <div class="info-box text-bg-success">
            <span class="info-box-icon"><i class="bi bi-flower1"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Produk</span>
              <span class="info-box-number"><?= number_format($jml_produk) ?></span>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="info-box text-bg-info">
            <span class="info-box-icon"><i class="bi bi-people-fill"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Customer</span>
              <span class="info-box-number"><?= number_format($jml_customer) ?></span>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="info-box text-bg-warning">
            <span class="info-box-icon"><i class="bi bi-receipt-cutoff"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Transaksi</span>
              <span class="info-box-number"><?= number_format($jml_transaksi) ?></span>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="info-box text-bg-danger">
            <span class="info-box-icon"><i class="bi bi-cash-coin"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Penjualan</span>
              <span class="info-box-number">
                Rp <?= number_format($total_penjualan) ?>
              </span>
            </div>
          </div>
        </div>
  
      </div>
      <!-- ================= /INFO BOX ================= -->

      <!-- ================= CONTENT ROW ================= -->
      <div class="row">

        <!-- Transaksi Terbaru -->
        <div class="col-lg-6">
          <div class="card shadow-sm">
            <div class="card-body p-1">
            <div class="card-header bg-white">
              <h5 class="mb-0">Transaksi Terbaru</h5>
            </div>
            <div class="card-body table-responsive">
              <table class="table table-hover">
                <thead class="table-light">
                  <tr>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
<?php if (mysqli_num_rows($q_transaksi_terbaru) > 0): ?>
  <?php while ($trx = mysqli_fetch_assoc($q_transaksi_terbaru)): ?>
    <tr>
      <td><?= date('d-m-Y', strtotime($trx['tanggal'])) ?></td>
      <td><?= htmlspecialchars($trx['nama_customer']) ?></td>
      <td>Rp <?= number_format($trx['total_harga']) ?></td>
      <td>
      <?php if ($trx['status_transaksi'] == 'Dikirim'): ?>
        <span class="badge bg-success">Dikirim</span>
      <?php elseif ($trx['status_transaksi'] == 'Diproses'): ?>
        <span class="badge bg-warning">Diproses</span>
      <?php else: ?>
        <span class="badge bg-secondary">
          <?= htmlspecialchars($trx['status_transaksi']) ?>
        </span>
      <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="4" class="text-center text-muted">
            Belum ada transaksi
          </td>
        </tr>
      <?php endif; ?>
      </tbody>

              </table>
            </div>
          </div>
          </div>
        </div>

        <!-- Produk Terlaris -->
        <div class="col-lg-6">
          <div class="card shadow-sm">
            <div class="card-body p-1">
            <div class="card-header bg-white">
              <h5 class="mb-0">Produk Terlaris</h5>
            </div>
            <div class="card-body">
              <div class="product mt-3">
                        🌷 Tulip Pink
                        <div class="progress">
                            <div class="progress-bar bg-danger-subtle" style="width:80%">11</div>
                        </div>
                    </div>

                    <div class="product mt-3">
                        🌼 Daisy
                        <div class="progress">
                            <div class="progress-bar bg-secondary" style="width:50%">10</div>
                        </div>
                    </div>

                    <div class="product mt-3">
                        🌹 Tulip Merah
                        <div class="progress">
                            <div class="progress-bar bg-danger" style="width:75%">10</div>
                        </div>
                    </div>
            </div>
          </div>
          </div>
        </div>

        <div class="row mt-4">
      <!-- Stok Hampir Habis -->
      <div class="col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body p-1">
          <div class="card-header bg-white">
            <h6 class="mb-0">Stok Hampir Habis</h6>
          </div>
          <div class="card-body">
            🌷 Tulip Pink <span class="text-muted">(sisa 2)</span><br>
            🌹 Tulip Merah <span class="text-muted">(sisa 3)</span>
          </div>
        </div>
      </div>
      </div>
      
      <!-- Customer Baru -->
      <div class="col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body p-1">
          <div class="card-header bg-white">
            <h6 class="mb-0">Customer Baru Hari Ini</h6>
          </div>
          <div class="card-body text-center">
            <h3 class="text-success">+2</h3>
            <small class="text-muted">pelanggan baru</small>
          </div>
        </div>
      </div>
        </div>

      <!-- Target Penjualan -->
      <div class="col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body p-1">
          <div class="card-header bg-white">
            <h6 class="mb-0">Target Penjualan Bulan Ini</h6>
          </div>
          <div class="card-body p-1">
            <div class="progress mb-2">
              <div class="progress-bar bg-success" style="width:32%">32%</div>
            </div>
            <small class="text-muted">Rp 1.609.000 / Rp 5.000.000</small>
          </div>
        </div>
      </div>
        </div>
    </div>



      </div>
      <!-- ================= /CONTENT ROW ================= -->

    </div>
  </div>

</main>
