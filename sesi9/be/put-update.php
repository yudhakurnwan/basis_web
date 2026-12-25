<?php
        include "../koneksilt.php";
        if(isset($_POST['vh_update'])){
            $id = $_GET['id'];
            $judul = $_POST['judul'];
            $isi = $_POST['isi'];
            $tanggal = $_POST['tanggal'];

            $query = "UPDATE artikel SET judul='$judul', isi='$isi', tanggal='$tanggal' WHERE id='$id'";
            mysqli_query($conn, $query);
            header("Location: ../fe/list-artikel.php");
            exit;
        }
        ?>