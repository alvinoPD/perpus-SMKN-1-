<?php
include 'koneksi.php';

if(!isset($_GET['No'])){
    die("mohon masuk lewat tombol.");
}

$no = $_GET['No'];

$query = mysqli_query($koneksi, "SELECT * FROM data_buku WHERE No='$no'");

$row = mysqli_fetch_assoc($query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style/edit.css">
    <?php
    include 'navbar.php';
    ?>
</head>
<body>

    <form method="POST" action="update.php">
    <!-- kirim primary key -->
    <input type="hidden" name="No" value="<?= $row['No']; ?>">
    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">ID</label><br>
        <input class="form-control" type="text" name="ID" value="<?= $row['ID']; ?>" required><br><br>
    </div>

    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">Nama_buku</label><br>
        <input class="form-control" type="text" name="Nama_buku" value="<?= $row['Nama_buku']; ?>" required><br><br>
    </div>

    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">Pengarang</label><br>
        <input class="form-control" type="text" name="Pengarang" value="<?= $row['Pengarang']; ?>" required><br><br>
    </div>

    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">Penerbit</label><br>
        <input class="form-control" type="text" name="Penerbit" value="<?= $row['Penerbit']; ?>" required><br><br>
    </div>

    <button class="btn btn-info" type="submit">Update</button>
</form>

</body>
</html>