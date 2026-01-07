<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">Data Pelanggan</h3>
                <p class="text-muted mb-0">Untuk Menambahkan Data Pelanggan Yang Baru</p>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="dashboard.php?menu=pelanggan">Kembali</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Form Pelanggan</li>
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
                  <form method="post" action="form/customer/simpan_customer.php" >
                    <!--begin::Body-->
                    <div class="card-body">
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-4 col-form-label">ID Customer</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputEmail3" name="txtIDcustomer" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Nama Customer</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputPassword3" name="txtNamacustomer" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-4 col-form-label">Alamat</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputPassword3" name="txtAlamat" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputjumlah" class="col-sm-4 col-form-label">Telepon</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="inputTelepon3" name="txtTelepon" />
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