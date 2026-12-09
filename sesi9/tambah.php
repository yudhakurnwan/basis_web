<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Halaman Tambah</h3>
    <?php
        include "koneksilt.php";
        if(isset($_POST['vh_simpan'])){
            $judul = $_POST['judul'];
            $isi = $_POST['isi'];
            $tahun = $_POST['tanggal'];

            $query = "INSERT INTO artikel (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')";
            mysqli_query($conn, $query);
            header("Location: indexlt.php");
            exit;
        }
        ?>
    <form method="POST">
        judul : <input type="text" name="judul"><br>
        isi : <input type="text" name="isi"><br>
        tahun : <input type="text" name="tahun"><br>
        <button type="submit" name="vh_simpan">Simpan</button>
    </form>
</body>
</html>