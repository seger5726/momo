<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">Data Pelanggan</h3>
                <p class="text-muted mb-0">Untuk Memperbarui Isi Data Pelanggan</p>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="dashboard.php?menu=customer">Kembali</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Form Edit Pelanggan</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row g-4">
              <!--begin::Col-->
              <div class="col-12">
               
              </div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-md-6">

                <!--begin::Horizontal Form-->
                <div class="card card-success card-outline mb-4">
                  <!--begin::Header-->
                  <div class="card-header">
                    <div class="card-title">Form Input Data Pelanggan</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
<?php
include "koneksi.php";

$idtr = $_GET['id_transaksi'];

$sql = mysqli_query($koneksi, " SELECT 
        t.id_transaksi,
        t.id_customer,
        t.id_produk,
        t.id_kategori,
        t.tanggal,
        t.jumlah,
        (p.harga * t.jumlah) AS total_harga,
        t.status_transaksi,
        p.nama_produk,
        k.nama_kategori,
        c.nama_customer
    FROM tbl_transaksi t
    JOIN tbl_produk p ON t.id_produk = p.id_produk
    JOIN tbl_customer c ON t.id_customer = c.id_customer
    JOIN tbl_kategori k ON t.id_kategori = k.id_kategori
    WHERE t.id_transaksi = '$idtr'
");



$data = mysqli_fetch_array($sql);
?>

<form method="post" action="form/transaksi/simpan_editransaksi.php">

  <!-- ID TRANSAKSI -->
  <input type="hidden" name="txttr" value="<?= $data['id_transaksi']; ?>">

  <!-- ID CUSTOMER (HIDDEN) -->
  <input type="hidden" name="txtcs" value="<?= $data['id_customer']; ?>">

  <!-- TANGGAL -->
  <div class="card-body">
  <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Tanggal</label>
    <div class="col-sm-8">
      <input type="date" name="txttgl"
             value="<?= $data['tanggal']; ?>"
             class="form-control" required>
    </div>
  </div>

  <!-- CUSTOMER (TAMPIL SAJA) -->
  <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Customer</label>
    <div class="col-sm-8">
      <input type="text" class="form-control"
             value="<?= $data['nama_customer']; ?>" readonly>
    </div>
  </div>

  <!-- PRODUK -->
  <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Produk</label>
    <div class="col-sm-8">
      <select name="txtpro" class="form-control" required>
        <option value="">Pilih Produk</option>
        <?php
        $produk = mysqli_query($koneksi, "SELECT * FROM tbl_produk");
        while ($p = mysqli_fetch_array($produk)) {
          $selected = ($p['id_produk'] == $data['id_produk']) ? 'selected' : '';
        ?>
          <option value="<?= $p['id_produk']; ?>" <?= $selected; ?>>
            <?= $p['nama_produk']; ?>
          </option>
        <?php } ?>
      </select>
    </div>
  </div>

  <!-- KATEGORI -->
  <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Kategori</label>
    <div class="col-sm-8">
      <select name="txtkate" class="form-control" required>
        <option value="">Pilih Kategori</option>
        <?php
        $kategori = mysqli_query($koneksi, "SELECT * FROM tbl_kategori");
        while ($k = mysqli_fetch_array($kategori)) {
          $selected = ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : '';
        ?>
          <option value="<?= $k['id_kategori']; ?>" <?= $selected; ?>>
            <?= $k['nama_kategori']; ?>
          </option>
        <?php } ?>
      </select>
    </div>
  </div>

  <!-- JUMLAH -->
  <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Jumlah</label>
    <div class="col-sm-8">
      <input type="number" name="txtjml"
             value="<?= $data['jumlah']; ?>"
             class="form-control" required>
    </div>
  </div>

  <!-- TOTAL HARGA -->
  <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Total Harga</label>
    <div class="col-sm-8">
      <input type="number" name="txttoha" value="<?= $data['total_harga']; ?>" class="form-control" readonly>
    </div>
  </div>

  <!-- STATUS -->
  <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Status Pesanan</label>
    <div class="col-sm-8">
      <select name="txtst" class="form-control" required>
        <option value="Diproses" <?= $data['status_transaksi']=='Diproses'?'selected':'' ?>>Diproses</option>
        <option value="Dikirim" <?= $data['status_transaksi']=='Dikirim'?'selected':'' ?>>Dikirim</option>
        <option value="Selesai" <?= $data['status_transaksi']=='Selesai'?'selected':'' ?>>Selesai</option>
      </select>
    </div>
  </div>

  <div class="card-footer">
    <button type="submit" class="btn btn-success">Save</button>
    <button type="reset" class="btn float-end">Cancel</button>
  </div>
<!--end::Footer-->
                  </form>
                  <!--end::Form-->
                </div>
                <!--end::Horizontal Form-->
            </div>
        </div>
    </div>
</div>