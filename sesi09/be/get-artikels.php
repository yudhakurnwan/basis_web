<?php
        include "../koneksilt.php";
        $data = mysqli_query(
            $conn,
           "SELECT ROW_NUMBER() OVER (ORDER BY id ASC) AS nomor, id, judul, isi, tanggal FROM artikel ORDER BY id ASC"
        );
    ?>