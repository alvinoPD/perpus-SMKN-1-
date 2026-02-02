<?php
include 'koneksi.php';

if(!isset($_GET['No'])){
    die('masuk lewat tombol');
}

$no = $_GET['No'];

$query = mysqli_query($koneksi, " DELETE FROM data_buku WHERE No='$no'");

if($query){
    header("Location: read.php");
    exit;
}else{
    echo"gagal hapus".mysqli_error($koneksi);
}
?>