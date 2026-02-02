<?php
include 'koneksi.php';

if($_SERVER["REQUEST_METHOD"]=='POST'){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];

    $query = "INSERT INTO data_buku (ID,Nama_buku,Pengarang,Penerbit) VALUES('$id','$nama','$pengarang','$penerbit')";
    $sql = mysqli_query($koneksi, $query);

    if($sql){
        header("location:index.php");
        
    }else{
        echo "gagal bang";
    }
}else{
    echo "bang gagal nihh";
}
?>