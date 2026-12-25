<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include '../be/put-update.php';
    ?>
    <h3>Halaman Edit</h3>
    <?php
        include "../koneksilt.php";
        $id = $_GET['vh_id'];
        $data = mysqli_query(
            $conn,
            "SELECT * FROM artikel WHERE id = '$id'" 
        );
        $artikel = mysqli_fetch_assoc($data);
        ?>
    <form method="POST" action="../be/put-update.php?id=<?= $artikel['id'] ?>">
        judul : <input type="text" name="judul" value="<?= $artikel['judul'] ?>"><br>
        isi : <input type="text" name="isi" value="<?= $artikel['isi'] ?>"><br>
        tahun : <input type="date" name="tanggal" value="<?= $artikel['tanggal'] ?>"><br>
        <button type="submit" name="vh_update">update</button>
    </form>
</body>
</html>