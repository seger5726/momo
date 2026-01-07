<?php
include "../../koneksi.php";
$kodecs = $_GET['id_customer'];
$sql = mysqli_query($koneksi, "DELETE FROM tbl_customer WHERE id_customer = '$kodecs'");
if($sql){
    header('location:./../../../bunga/dashboard.php?menu=customer');
}else{
    echo "Data gagal dihapus";
}
?>