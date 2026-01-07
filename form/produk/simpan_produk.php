<?php
include "../../koneksi.php";

$pr     = $_POST['txtIdproduk'];
$sp     = $_POST['txtIdsuplier'];
$napro  = $_POST['txtNamaproduk'];
$hrg    = $_POST['txtHarga'];
$stok   = $_POST['txtStok'];
$status = $_POST['status'];

// === PROSES GAMBAR ===
$gambar      = $_FILES['gambar']['name'];
$tmp_gambar  = $_FILES['gambar']['tmp_name'];

$folder = "../../../bunga/assets/img/produk/";

// buat nama file unik
$nama_gambar = $gambar;

// upload file ke folder
move_uploaded_file($tmp_gambar, $folder . $nama_gambar);

$sql = mysqli_query($koneksi, "INSERT INTO tbl_produk 
    (id_produk, id_suplier, nama_produk, harga, stok, terjual, status, gambar)
    VALUES
    ('$pr', '$sp', '$napro', '$hrg', '$stok', 0, '$status', '$nama_gambar')
");

if ($sql) {
    header('location:./../../../bunga/dashboard.php?menu=produk');
} else {
    echo "Gagal menyimpan data";
}
