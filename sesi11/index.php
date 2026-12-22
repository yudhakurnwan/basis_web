<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi Mahasiswa</title>
    <style>
        * { box-sizing: border-box; }
        table { border-collapse: collapse; width: 100%; }
        body { font-family: Arial; margin: 0; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; }
        th { background: #0f6b52; color: white; }
        h1 { color: #0f6b52; }
        button { padding: 5px 12px; border: 0; border-radius: 4px; color: white; background: #1976d2; cursor: pointer; }
        .hapus { background: #d32f2f; }
    </style>
</head>
<body>
    <?php
        include "koneksi.php";
        $stmt = mysqli_prepare($conn, "SELECT id, nama_barang, kategori, harga, stok FROM barang ORDER BY id");
        mysqli_stmt_execute($stmt);
        $data = mysqli_stmt_get_result($stmt);
    ?>
    <h3>Data Barang Koperasi</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No</th><th>Nama Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th>
        </tr>
        <?php
            $no = 1;
            while($baris = mysqli_fetch_assoc($data)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($baris['nama_barang']) ?></td>
            <td><?= htmlspecialchars($baris['kategori']) ?></td>
            <td>Rp <?= number_format($baris['harga'], 0, ',', '.') ?></td>
            <td><?= $baris['stok'] ?></td>
            <td>
                <a href="edit.php?vh_id=<?= $baris['id'] ?>"><button type="button">Edit</button></a>
                <form method="POST" action="hapus.php" style="display:inline"
                        onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                    <input type="hidden" name="vh_id" value="<?= $baris['id'] ?>">
                    <button class="hapus" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>