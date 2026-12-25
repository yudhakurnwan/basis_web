<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include '../be/post-tambah.php';
    ?>
    <h3>Halaman Tambah</h3>
    <form method="POST">
        judul : <input type="text" name="judul"><br>
        isi : <input type="text" name="isi"><br>
        tahun : <input type="date" name="tanggal"><br>
        <button type="submit" name="vh_simpan">Simpan</button>
    </form>
</body>
</html>