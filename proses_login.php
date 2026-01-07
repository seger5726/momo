<?php
session_start();
include "koneksi.php";
$username   = $_POST['txtUsername'];
$password   = $_POST['txtPassword'];
$sql = mysqli_query($koneksi,"SELECT * FROM tbl_login WHERE username='$username' AND password='$password'");
if(mysqli_num_rows($sql) > 0){
    $_SESSION['username'] = $username;
    header('location:./dashboard.php');
}else{
    echo "Sorry your password wrong!";
}
?>