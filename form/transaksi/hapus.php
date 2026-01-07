<?php
include "../../koneksi.php";

if (!isset($_GET['id_transaksi'])) {
    die("ID tidak ditemukan");
}

$idtr = mysqli_real_escape_string($koneksi, $_GET['id_transaksi']);

$sql = mysqli_query(
    $koneksi,
    "DELETE FROM tbl_transaksi WHERE id_transaksi='$idtr'"
);

if ($sql) {
    header("Location: ./../../../bunga/dashboard.php?menu=transaksi");
    exit;
} else {
    die("Gagal hapus: " . mysqli_error($koneksi));
}
