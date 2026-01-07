<?php include "koneksi.php"; ?>

<!-- App Content -->
<div class="app-content">
  <div class="container-fluid">
  <br>
    <!-- Header -->
    <section class="content-header mb-4">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h3 class="fw-bold mb-1">Isi Data Pelanggan</h3>
          <p class="text-muted mb-0">Menu Yang Berisi Data Para Pelanggan</p>
        </div>
        <a href="dashboard.php?menu=addcustomer" class="btn bg-info-subtle">
          <i class="bi bi-plus-lg"></i> Tambah Customer
        </a>
      </div>
    </section>

    <!-- Card Table -->
    <div class="card shadow-sm rounded-4">
      <div class="card-body p-1">
        <div class="table-rounded">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th style="width: 60px">No</th>
                <th>ID Customer</th>
                <th>Nama Customer</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th style="width: 150px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $sql = mysqli_query($koneksi, "SELECT * FROM tbl_customer");
              while ($data = mysqli_fetch_array($sql)) {
              ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $data['id_customer']; ?></td>
                  <td><?= $data['nama_customer']; ?></td>
                  <td><?= $data['alamat']; ?></td>
                  <td><?= $data['no_hp']; ?></td>
                  <td>
                    <a href="dashboard.php?menu=editcustomer&id_customer=<?= $data['id_customer']; ?>" 
                       class="btn bg-primary-subtle btn-sm">
                      Edit
                    </a>
                    <a href="form/customer/hapus.php?id_customer=<?= $data['id_customer']; ?>" 
                       onclick="return confirm('Yakin hapus data ini?')" 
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
