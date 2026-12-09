<?php
    include "koneksilt.php";

        $id = $_GET['vh_id'];
        $query = "DELETE FROM artikel WHERE id = '$id'";
        mysqli_query($conn, $query);
        header("Location: indexlt.php");
        exit;
?>