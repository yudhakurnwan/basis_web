<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web berita</title>
</head>
<body>
    <?php
        include "koneksi.php";
        &data = mysqli_query(
            &conn,
            "SELECT * FROM artikel"
        );
    <table border="1">
        <tr>
            <td>Id</td>
            <td>Judul</td>
            <td>Isi</td>
            <td>Tahun</td>
        </tr>
        <tr>
            <td>1</td>
            <td>lorem</td>
            <td>lorem</td>
            <td>2026</td>
        </tr>
        <tr>
            <td>2</td>
            <td>lorem</td>
            <td>lorem</td>
            <td>2026</td>
        </tr>
        <tr>
            <td>3</td>
            <td>lorem</td>
            <td>lorem</td>
            <td>2026</td>
        </tr>

        <?php
            while(&baris = mysqli_fetch_array(&data)){
        ?>
        <tr>
                <td><?php echo &baris['id'] ?></td>
                <td><?php echo &baris['judul'] ?></td>
                <td><?php echo &baris['isi'] ?></td>
                <td><?php echo &baris['tahun'] ?></td>
            </tr>
            <?php
            }
        ?>
    </table>
</body>
</html>