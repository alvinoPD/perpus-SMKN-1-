<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "perpustakaan_smeas";

$koneksi = mysqli_connect($server,$username,$password,$database);

if($koneksi==TRUE){
    // echo "berhasil";
}else{
    // echo "gagal";
}
?>