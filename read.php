<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style/read.css">
</head>
<body>
    <?php
include 'koneksi.php';
include 'navbar.php';
$query =mysqli_query($koneksi,"SELECT * FROM  data_buku");
$no=1;
?>

<h2 class="header-read">Data buku</h2>
<table class='table'>
<thead>
    <tr>
        <th>No</th>
        <th>ID</th>
        <th>Nama buku</th>
        <th>Pengarang</th>
        <th>Penerbit</th>
        <th>Edit</th>
        <th>Hapus</th>
    </tr>
</thead>

<tbody>
    <?php
    while($row=mysqli_fetch_assoc($query)){
    ?>
    <tr>
        <td><?=$no++;?>:</td>
        <td><?=$row['ID']; ?></td>
        <td><?=$row['Nama_buku']; ?></td>
        <td><?=$row['Pengarang']; ?></td>
        <td><?=$row['Penerbit']; ?></td>
        <td><a href="edit.php?No=<?= $row['No']; ?>">edit</a></td>
        <td><a href="hapus.php?No=<?= $row['No']; ?>">hapus</a></td>
        
    </tr>

    <?php
    }
    ?>
</tbody>
</table>

</body>
</html>