<?php
include "../../koneksi.php";
$pr = $_GET['id_produk'];
$sql = mysqli_query($koneksi, "DELETE FROM tbl_produk WHERE id_produk = '$pr'");
if($sql){
    header('location:./../../../bunga/dashboard.php?menu=produk');
}else{
    echo "Data gagal dihapus";
}
?>