<?php
        include "../koneksilt.php";
        if(isset($_POST['vh_simpan'])){
            $judul = $_POST['judul'];
            $isi = $_POST['isi'];
            $tanggal = $_POST['tanggal'];

            $query = "INSERT INTO artikel (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')";
            mysqli_query($conn, $query);
            header("Location: ../fe/indexlt.php");
            exit;
        }
        ?>