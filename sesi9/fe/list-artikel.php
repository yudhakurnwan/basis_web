<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web berita</title>
</head>
<body>  
    
    <?php
        include '../be/get-artikels.php';
    ?>

    <a href="tambah.php">
        <button>Tambah Data</button>
    </a>
    <table border="1">
        <?php
            while($baris = mysqli_fetch_assoc($data)){
            ?>
        <tr>
                <td><?php echo $baris['nomor'] ?></td>
                <td><?php echo $baris['judul'] ?></td>
                <td><?php echo $baris['isi'] ?></td>
                <td><?php echo $baris['tanggal'] ?></td>
                <td>
                    <a href="../be/hapus.php?vh_id=<?php echo $baris['id'] ?>">
                        <button>Hapus</button>
                    </a>
                    <a href="edit.php?vh_id=<?= $baris['id'] ?>">
                        <button>Edit</button>
                    </a>
                </td>
            </tr> 
        <?php
            }
        ?>
        </table>
</body>
</html>