<?php include "koneksi.php"; ?>
<!--begin::App Content-->
<div class="app-content"> 
              <div class="col-sm-3">    
              </div>
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <br>
              <div class="row">
                <div class="content-wrappe">
  <section class="content-header">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h3 class="fw-bold">Isi Data Pesanan</h3>
          <p class="text-muted">Menu Yang Berisi Data Pesanan Pelanggan</p>
        </div>
        <a href="dashboard.php?menu=addtransaksi" class="btn bg-info-subtle">
          <i class="bi bi-plus-lg"></i> Tambah Pesanan
        </a>
      </div>
    </div>
  </section>
  <!-- Content -->
      <div class="card-body">
        <div class="table-responsive rounded-4 overflow-hidden" style="border-radius:15px;" >
          <table class="table table-bordered table-hover mb-0">
            <tr>
              <th>No</th>
              <th>Tanggal</th>
              <th>ID Pesanan</th>
              <th>Customer</th>
              <th>Produk</th>
              <th>Kategori</th>
              <th>Total Harga</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <?php
            $no = 1;
          $sql = mysqli_query($koneksi, " SELECT 
            t.id_transaksi,
            t.id_customer,
            t.id_produk,
            t.tanggal,
            t.jumlah,
            (p.harga * t.jumlah) AS total_otomatis,
            t.status_transaksi,
            p.nama_produk,
            k.nama_kategori,
            p.harga,
            c.nama_customer
          FROM tbl_transaksi t
          LEFT JOIN tbl_produk p ON t.id_produk = p.id_produk
          LEFT JOIN tbl_customer c ON t.id_customer = c.id_customer
          LEFT JOIN tbl_kategori k ON t.id_kategori = k.id_kategori
          ORDER BY t.tanggal asc
        ");
            $no = 1;
            while($data = mysqli_fetch_array($sql)){
            ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= date('d-m-Y', strtotime($data['tanggal'])); ?></td>
              <td><?= $data['id_transaksi']; ?></td>
              <td><?= $data['nama_customer']; ?></td>
              <td><?= $data['nama_produk']; ?></td>
              <td><?= $data['nama_kategori']; ?></td>
              <td>Rp <?= number_format($data['total_otomatis'], 0, ',', '.'); ?></td>
              <td>
              <?php
              if ($data['status_transaksi'] == 'Diproses') {
                  echo '<span class="badge bg-warning">Diproses</span>';
              } elseif ($data['status_transaksi'] == 'Dikirim') {
                  echo '<span class="badge bg-primary">Dikirim</span>';
              } elseif ($data['status_transaksi'] == 'Selesai') {
                  echo '<span class="badge bg-success">Selesai</span>';
              }
              ?>
              </td>
              <td>
                <a href="dashboard.php?menu=editransaksi&id_transaksi=<?= $data['id_transaksi']; ?>" class="btn bg-primary-subtle btn-sm">
                  Edit
                </a>
                <a href="form/transaksi/hapus.php?id=<?= $data['id_transaksi']; ?>" 
                   onclick="return confirm('Yakin hapus pesanan ini?')" 
                   class="btn bg-danger-subtle btn-sm">
                  Hapus
                </a>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  </div>
</div>
