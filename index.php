<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan SMKN 1 SBY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <?php
    include 'navbar.php';
    ?>
    <div class="teks">
        <h2>Perpustakaan SMKN 1 SBY</h2>
        <p> (masukan buku anda) </p>
    </div>
    <form action="proses.php" method="POST" type="input" class="input">
    <div>
    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">ID buku</label>
        <input type="text" class="form-control" id="id" name="id" placeholder="masukan ID">
    </div>
    <br>
    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">Nama buku</label>
        <input type="text" class="form-control" id="nama" name="nama" placeholder="masukan nama">
    </div>
    <br>
    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">Pengarang buku</label>
        <input type="text" class="form-control" id="pengarang" name="pengarang" placeholder="masukan nama pengarang buku">
    </div>
    <br>
    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">Penerbit buku</label>
        <input type="text" class="form-control" id="penerbit" name="penerbit" placeholder="masukan nama penerbit buku">
    </div>
    <br>
    <button type="submit" name="submit" class="btn btn-info">daftarkan</button>

    </div>
    <br>
    
    </form>
</body>
</html>