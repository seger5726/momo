<!--begin::Sidebar Menu-->
<ul
  class="nav sidebar-menu flex-column"
  data-lte-toggle="treeview"
  role="navigation"
  aria-label="Main navigation"
  data-accordion="false"
  id="navigation"
>

  <!-- DASHBOARD -->
  <li class="nav-item menu-open">
    <a href="../bunga/dashboard.php" class="nav-link active">
      <i class="nav-icon bi bi-speedometer2"></i>
      <p>Dashboard</p>
    </a>
  </li>

  <!-- PRODUK BUNGA -->
  <li class="nav-item">
    <a href="dashboard.php?menu=produk" class="nav-link">
      <i class="nav-icon bi bi-bag-heart"></i>
      <p>Produk Bunga</p>
    </a>
  </li>

  <!-- CUSTOMER -->
  <li class="nav-item">
    <a href="dashboard.php?menu=customer" class="nav-link">
      <i class="nav-icon bi bi-people-fill"></i>
      <p>Pelanggan</p>
    </a>
  </li>

  <!-- TRANSAKSI -->
  <li class="nav-item">
    <a href="dashboard.php?menu=transaksi" class="nav-link">
      <i class="nav-icon bi bi-cash-stack"></i>
      <p>Pesanan</p>
    </a>
  </li>

  <!-- LAPORAN -->
  <li class="nav-item">
    <a href="#" class="nav-link">
      <i class="nav-icon bi bi-journal-text"></i>
      <p>
        Laporan
        <i class="nav-arrow bi bi-chevron-right"></i>
      </p>
    </a>

    <ul class="nav nav-treeview">
      <li class="nav-item">
        <a href="dashboard.php?menu=lap_barang" class="nav-link">
          <i class="nav-icon bi bi-flower2"></i>
          <p>Laporan Produk</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="dashboard.php?menu=lap_customer" class="nav-link">
          <i class="nav-icon bi bi-person-heart"></i>
          <p>Laporan Pelanggan</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="dashboard.php?menu=lap_transaksi" class="nav-link">
          <i class="nav-icon bi bi-receipt"></i>
          <p>Laporan Penjualan</p>
        </a>
      </li>
    </ul>
  </li>

</ul>
<!--end::Sidebar Menu-->
