<?php
include "koneksi.php";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int) ($_POST['vh_id'] ?? 0);
    $stmt = mysqli_prepare($conn, "DELETE FROM barang WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
header("Location: index.php");
exit;