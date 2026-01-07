<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../../koneksi.php";

$idtr   = mysqli_real_escape_string($koneksi, $_POST['txttr']);
$tgl   = mysqli_real_escape_string($koneksi, $_POST['txttgl']);
$idcs  = mysqli_real_escape_string($koneksi, $_POST['txtcs']);
$idpro = mysqli_real_escape_string($koneksi, $_POST['txtpro']);
$kr = mysqli_real_escape_string($koneksi, $_POST['txtkate']);
$jml   = mysqli_real_escape_string($koneksi, $_POST['txtjml']);
$st   = mysqli_real_escape_string($koneksi, $_POST['txtst']);

$qharga = mysqli_query($koneksi, "SELECT harga FROM tbl_produk WHERE id_produk='$idpro'");
$datah  = mysqli_fetch_array($qharga);
$harga  = $datah['harga'];

$total = $harga * $jml;

$sql = mysqli_query($koneksi, " UPDATE tbl_transaksi SET
    id_kategori = '$kr',
    id_customer = '$idcs',
    id_produk   = '$idpro',
    tanggal     = '$tgl',
    jumlah      = '$jml',
    total_harga = '$total',
    status_transaksi  = '$st'
  WHERE id_transaksi = '$idtr'
");

if ($sql) {
    header("Location: ./../../../bunga/dashboard.php?menu=transaksi");
    exit;
} else {
    die('Gagal update: ' . mysqli_error($koneksi));
}
