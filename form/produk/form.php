<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">Data Produk Bunga</h3>
                <p class="text-muted mb-0">Untuk Menambahkan Data Bunga Yang Baru</p>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="dashboard.php?menu=produk">Kembali</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Form Produk Bunga</li>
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
                    <div class="card-title">Form Input Data Produk Bunga</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Form-->
                  <form method="post" action="form/produk/simpan_produk.php" enctype="multipart/form-data">
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">ID Produk</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtIdproduk" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">ID Supplier</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtIdsuplier" />
                        </div>
                      </div>
                      <!-- GAMBAR PRODUK -->
                      <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Gambar Produk</label>
                        <div class="col-sm-8">
                          <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Nama Produk</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputPassword3" name="txtNamaproduk" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputharga" class="col-sm-4 col-form-label">Harga</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputharga" name="txtHarga" />
                        </div>
                      </div>
                       <!-- STOK -->
                      <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Stok</label>
                        <div class="col-sm-8">
                          <input type="number" name="txtStok" class="form-control" required>
                        </div>
                      </div>
                      <!-- STATUS -->
                      <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Status</label>
                        <div class="col-sm-8">
                          <select name="status" name="status" class="form-control">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Habis">Habis</option>
                          </select>
                        </div>
                      </div>
                      <!-- Terjual -->
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Bunga Terjual</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputPassword3" name="txtTerjual" />
                        </div>
                      </div>
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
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
