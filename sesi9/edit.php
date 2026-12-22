<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include "koneksilt.php";
        if(isset($_POST['vh_update'])){
            $judul = $_POST['judul'];
            $isi = $_POST['isi'];
            $tahun = $_POST['tanggal'];

            $query = "UPDATE artikel SET judul='$judul', isi='$isi', tanggal='$tanggal' WHERE id='$id'";
            mysqli_query($conn, $query);
            header("Location: indexlt.php");
            exit;
        }
        ?>
    <h3>Halaman Edit</h3>
    <?php
        include "koneksilt.php";
        $id = $_GET['vh_id'];
        $data = mysqli_query(
            $conn,
            "SELECT * FROM artikel WHERE id = '$id'" 
        );
        $artikel = mysqli_fetch_assoc($data);
        ?>
    <form method="POST">
        judul : <input type="text" name="judul" value="<?= $artikel['judul'] ?>"><br>
        isi : <input type="text" name="isi" value="<?= $artikel['isi'] ?>"><br>
        tahun : <input type="text" name="tahun" value="<?= $artikel['tanggal'] ?>"><br>
        <button type="submit" name="vh_update">update</button>
    </form>
</body>
</html>