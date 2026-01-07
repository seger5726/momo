<?php
include "../../koneksi.php";
$kodecs = $_POST['txtIdcustomer'];
$namacs = $_POST['txtNamacustomer'];
$alamat = $_POST['txtAlamat'];
$tlp = $_POST['txtTelepon'];
$sql = mysqli_query($koneksi, "INSERT INTO tbl_customer values('$kodecs','$namacs','$alamat','$tlp')");
if($sql){
    header('location:./../../../bunga/dashboard.php?menu=customer');
}
