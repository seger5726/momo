<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../../koneksi.php";

$idtr    = $_POST['txttr'];
$tgl    = $_POST['txttgl'];
$idcs   = $_POST['txtcs'];
$idpro  = $_POST['txtpro'];
$kr  = $_POST['txtkate'];
$jml    = $_POST['txtjml'];
$st = $_POST['txtst'];

/* Ambil harga produk */
$qharga = mysqli_query($koneksi, "SELECT harga FROM tbl_produk WHERE id_produk='$idpro'");
$datah  = mysqli_fetch_array($qharga);
$harga  = $datah['harga'];

$total = $harga * $jml;

$sql = mysqli_query($koneksi, "INSERT INTO tbl_transaksi
  (id_transaksi, tanggal, id_customer, id_produk, id_kategori, jumlah, status_transaksi, total_harga)
  VALUES
  ('$idtr', '$tgl', '$idcs', '$idpro', '$kr', '$jml', '$st', '$total')
");

if (!$sql) {
    die(mysqli_error($koneksi));
}

header("Location: ./../../../bunga/dashboard.php?menu=transaksi");
exit;