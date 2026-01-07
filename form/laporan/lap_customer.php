<?php include "koneksi.php" ?>
<!--begin::App Content-->
<div class="app-content"> 
              <div class="col-sm-6">    
              </div>
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <br>
              <div class="row">
                <div class="col-md-6">
                  <div class="card mb-4">
                  <div class="card-header">
                    <a href="form/laporan/lap_customer_cetak.php" 
                      target="_blank"
                      class="btn btn-outline-primary btn-sm">
                      <i class="bi bi-printer"></i> Cetak
                    </a>
                  </div>
                  <!-- /.card-header -->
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
