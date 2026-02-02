<?php
include 'koneksi.php';

if (!isset($_POST['No'])) {
    die("Data tidak lengkap.");
}

$no = $_POST['No'];
$id = $_POST['ID'];
$nama_buku = $_POST['Nama_buku'];
$pengarang = $_POST['Pengarang'];
$penerbit = $_POST['Penerbit'];

$query = "UPDATE data_buku
            SET ID = '$id',
                Nama_buku = '$nama_buku',
                Pengarang = '$pengarang',
                Penerbit = '$penerbit'
            WHERE No = '$no'";

$update = mysqli_query($koneksi, $query);

if($update){
    header("Location: read.php");
    exit;

}else{
    echo "update gagal".mysqli_error($koneksi);
}
?>