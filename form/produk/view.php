<?php include "koneksi.php" ?>
<!--begin::App Content-->
<link rel="stylesheet" href="dist/css/custom.css">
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
          <h3 class="fw-bold">Kepo Sama Bunga Di Toko Kami?</h3>
          <p class="text-muted">Berikut produk bunga yang tersedia di Toko Seger</p>
        </div>
        <a href="dashboard.php?menu=addproduk" class="btn bg-info-subtle">
          <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>
      </div>
    </div>
  </section>

  <!-- Content -->
  <section class="content">
    <div class="container-fluid">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">
            <i class="bi bi-flower1"></i> Produk Bunga
          </h5>
           <div class="input-group w-25">
          </div>
        </div>
    <!-- /.card-header -->
    <div class="card shadow-sm rounded-4">
      <div class="card-body p-0">
        <div class="table-card">
          <table class="table table-hover align-middle mb-0">
            <tr>
              <th>ID Produk</th>
              <th>Gambar</th>
              <th>Nama Produk</th>
              <th style="width: 40px">Harga</th>
              <th>Stok</th>
              <th>Terjual</th>
              <th>Status</th>
              <th> Aksi </th>
            </tr>
          </thead>
              <tbody>
                <?php

                $no = 1;
                $sql = mysqli_query($koneksi,"SELECT * FROM tbl_produk");
                while($data = mysqli_fetch_array($sql)){
                ?>
                <tr>
                  <td><?=$data['id_produk']?></td>
                  <td><img src="/bunga/assets/img/produk/<?= $data['gambar']; ?>" 
                      width="70"
                      height="70"
                      style="object-fit: cover; border-radius: 8px;">
                  </td>
                  <td><?=$data['nama_produk']?></td>
                  <td><?=$data['harga']?></td>
                  <td><?=$data['stok']?></td>
                  
                  <td><?= $data['terjual']; ?></td>
                  <td>
                    <?php if ($data['status'] == 'Tersedia') { ?>
                      <span class="badge bg-success">Tersedia</span>
                    <?php } else { ?>
                      <span class="badge bg-danger">Habis</span>
                    <?php } ?>
                  </td>

                  <td><a href="dashboard.php?menu=editproduk&id_produk=<?= $data['id_produk'] ?>" 
                      class="btn bg-primary-subtle btn-sm">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="form/produk/hapus.php?id_produk=<?= $data['id_produk'] ?>" 
                      onclick="return confirm('Yakin ingin menghapus data ini?');"
                      class="btn bg-danger-subtle btn-sm">
                      <i class="bi bi-trash"></i>
                    </a>
                    </td>
                </tr>
                <?php $no++;}?>
              </tbody>
            </table>
            </div>
            </div>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!--end::Row-->
  </div>
  <!--end::Container-->
</div>
<!--end::App Content-->