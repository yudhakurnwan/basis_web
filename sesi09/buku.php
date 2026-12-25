<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require 'koneksi.php';
$result = $conn->query('SELECT * FROM buku ORDER BY id');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; margin: 0; }
        .box { background: #fff; padding: 25px 30px; min-height: 100vh; box-sizing: border-box; }
        h2 { margin: 2; color: #1a4d8f; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #1a4d8f; color: #fff; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f5f8fc; }
        tr:hover { background: #e3edf9; }
        .logout { display: inline-block; margin-top: 20px; background: #d93025; color: #fff; padding: 9px 20px; border-radius: 5px; text-decoration: none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Daftar Buku Perpustakaan</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
        </tr>
        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['penulis']) ?></td>
            <td><?= htmlspecialchars($row['penerbit']) ?></td>
            <td><?= $row['tahun_terbit'] ?></td>
            <td><?= $row['stok'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a class="logout" href="logout.php">Logout</a>
</div>
</body>
</html>