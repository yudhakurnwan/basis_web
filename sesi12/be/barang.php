<?php
    include "../koneksi.php";
    $data = mysqli_query($conn, "SELECT * FROM barang ORDER BY id");
    $no = 1;
?>
<table border="1">
    <tr>
        <th>No</th><th>Nama Barang</th><th>Harga</th>
    </tr>
    <?php
        while($baris = mysqli_fetch_assoc($data)){
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($baris['barang']) ?></td>
        <td>Rp <?= number_format($baris['harga'], 0, ',', '.') ?></td>
    </tr>
    <?php
    }
    ?>
</table>