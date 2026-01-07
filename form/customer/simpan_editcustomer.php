<?php
include "../../koneksi.php";
$kodecs = $_POST['txtIdcustomer'];
$namacs = $_POST['txtNamacustomer'];
$alamat = $_POST['txtAlamat'];
$tlp = $_POST['txtTelepon'];
$sql = mysqli_query($koneksi,"UPDATE tbl_customer SET nama_customer = '$namacs', no_hp = '$tlp', alamat = '$alamat' WHERE id_customer = '$kodecs'");
if($sql){
    header('location:./../../../bunga/dashboard.php?menu=customer');
}
