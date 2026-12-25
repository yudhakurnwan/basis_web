<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $nama = "John Doe";
        $umur = 25;
        $pekerjaan = "Programmer";

        echo "<p>Nama: $nama</p>";
        echo "<p>Umur: $umur tahun</p>";
        echo "<p>Pekerjaan: $pekerjaan</p>";
    ?>
    <h3>
        Halo <?php echo $nama; ?>, umur kamu <?php echo $umur; ?> tahun dan kamu bekerja sebagai <?php echo $pekerjaan; ?>.
    </h3>
</body>
</html>