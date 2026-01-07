<?php
include "../../koneksi.php";

$pr     = $_POST['txtIdproduk'];
$sp     = $_POST['txtIdsuplier'];
$napro  = $_POST['txtNamaproduk'];
$hrg    = $_POST['txtHarga'];
$stok   = $_POST['txtStok'];
$status = $_POST['status'];

if (!empty($_FILES['gambar']['name'])) {

    $gambar     = $_FILES['gambar']['name'];
    $tmp        = $_FILES['gambar']['tmp_name'];
    $folder     = "../../../bunga/assets/img/produk/";
    $nama_baru  = $gambar;

    // hapus gambar lama
    if (file_exists($folder . $gambar_lama)) {
        unlink($folder . $gambar_lama);
    }

    // upload gambar baru
    move_uploaded_file($tmp, $folder . $nama_baru);

    $gambar_update = $nama_baru;
} else {
    // tidak ganti gambar
    $gambar_update = $gambar_lama;
}

$sql = mysqli_query($koneksi," UPDATE tbl_produk 
    SET
      id_suplier = '$sp',
      nama_produk = '$napro',
      harga = '$hrg',
      stok = '$stok',
      status = '$status',
      gambar='$gambar_update'
    WHERE id_produk = '$pr'
");

if ($sql) {
    header('location:./../../../bunga/dashboard.php?menu=produk');
} else {
    echo "Gagal update data";
}
