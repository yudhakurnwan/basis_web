<?php
include "koneksi.php";
$id = (int) ($_GET['vh_id'] ?? 0);
$pesan = "";

if(isset($_POST['vh_update'])){
    $nama = trim($_POST['nama_barang']);
    $kategori = trim($_POST['kategori']);
    $harga = filter_var($_POST['harga'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $stok = filter_var($_POST['stok'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if($nama === "" || $kategori === "" || $harga === false || $stok === false){
        $pesan = "Semua data wajib diisi. Harga dan stok harus angka 0 atau lebih.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE barang SET nama_barang=?, kategori=?, harga=?, stok=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssiii", $nama, $kategori, $harga, $stok, $id);
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    }
}

$stmt = mysqli_prepare($conn, "SELECT nama_barang, kategori, harga, stok FROM barang WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$barang){
    exit("Barang tidak ditemukan. <a href='index.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        input, button { padding: 6px; }
        h1 { color: #0f6b52; }
        button { border: 0; border-radius: 4px; color: white; background: #0f6b52; cursor: pointer; }
        form a { margin-left: 10px; color: #0f6b52; text-decoration: none; }
    </style>
</head>
<body>
    <h3>Halaman Edit</h3>
    <p style="color:red"><?= $pesan ?></p>
    <form method="POST">
        <p><label>Nama Barang : <input type="text" name="nama_barang" maxlength="100" required value="<?= htmlspecialchars($barang['nama_barang']) ?>"></label></p>
        <p><label>Kategori : <input type="text" name="kategori" maxlength="50" required value="<?= htmlspecialchars($barang['kategori']) ?>"></label></p>
        <p><label>Harga : <input type="number" name="harga" min="0" required value="<?= $barang['harga'] ?>"></label></p>
        <p><label>Stok : <input type="number" name="stok" min="0" required value="<?= $barang['stok'] ?>"></label></p>
        <button type="submit" name="vh_update">Update</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>