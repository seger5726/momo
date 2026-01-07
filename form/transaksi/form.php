<?php include "koneksi.php"; ?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">Data Pesanan</h3>
                <p class="text-muted mb-0">Untuk Menambahkan Data Pesanan Yang Baru</p>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="dashboard.php?menu=transaksi">Kembali</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Form Pesanan</li>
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
                    <div class="card-title">Form Input Data Pesanan</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="post" action="form/transaksi/simpan_transaksi.php">
                    <!-- TANGGAL -->
                    <div class="card-body">
                    <div class="row mb-3">
                      <label class="col-sm-4 col-form-label">Tanggal</label>
                      <div class="col-sm-8">
                        <input type="date"
                              name="txttgl"
                              value="<?= date('Y-m-d'); ?>"
                              class="form-control form-control-sm"
                              required>
                      </div>
                    </div>

                    <!-- CUSTOMER -->
                    <div class="row mb-3">
                      <label class="col-sm-4 col-form-label">Customer</label>
                      <div class="col-sm-8">
                        <select name="txtcs" class="form-control form-control-sm" required>
                          <option value="">-- Pilih Customer --</option>
                          <?php
                          $cs = mysqli_query($koneksi, "SELECT * FROM tbl_customer");
                          while ($c = mysqli_fetch_array($cs)) {
                          ?>
                            <option value="<?= $c['id_customer']; ?>">
                              <?= $c['id_customer']; ?> - <?= $c['nama_customer']; ?>
                            </option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                    <!-- PRODUK -->
                    <div class="row mb-3">
                      <label class="col-sm-4 col-form-label">Produk</label>
                      <div class="col-sm-8">
                        <select name="txtpro" class="form-control form-control-sm" required>
                          <option value="">-- Pilih Produk --</option>
                          <?php
                          $pr = mysqli_query($koneksi, "SELECT * FROM tbl_produk");
                          while ($p = mysqli_fetch_array($pr)) {
                          ?>
                            <option value="<?= $p['id_produk']; ?>">
                              <?= $p['id_produk']; ?> - <?= $p['nama_produk']; ?>
                            </option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                    <!-- KATEGORI -->
                    <div class="row mb-3">
                      <label class="col-sm-4 col-form-label">Kategori</label>
                      <div class="col-sm-8">
                        <select name="txtkate" class="form-control form-control-sm" required>
                          <option value="">-- Pilih Kategori --</option>
                          <?php
                          $kr = mysqli_query($koneksi, "SELECT * FROM tbl_kategori");
                          while ($k = mysqli_fetch_array($kr)) {
                          ?>
                            <option value="<?= $k['id_kategori']; ?>">
                              <?= $k['id_kategori']; ?> - <?= $k['nama_kategori']; ?>
                            </option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                    <!-- JUMLAH -->
                    <div class="row mb-3">
                      <label class="col-sm-4 col-form-label">Jumlah</label>
                      <div class="col-sm-8">
                        <input type="number"
                              name="txtjml"
                              class="form-control form-control-sm"
                              min="1"
                              required>
                      </div>
                    </div>

                    <!-- STATUS -->
                    <div class="row mb-3">
                      <label class="col-sm-4 col-form-label">Status Pesanan</label>
                      <div class="col-sm-8">
                        <select name="txtst" class="form-control form-control-sm" required>
                          <option value="">-- Pilih Status --</option>
                          <option value="Diproses">Diproses</option>
                          <option value="Dikirim">Dikirim</option>
                          <option value="Selesai">Selesai</option>
                        </select>
                      </div>
                    </div>

                    <!-- TOMBOL -->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-success">Save</button>
                      <button type="reset" class="btn float-end">Reset</button>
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
      </div>
