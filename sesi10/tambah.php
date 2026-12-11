<?php
session_start();
require 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? '');
    $tgl     = $_POST['tanggal_lahir'] ?? '';
    $alamat  = trim($_POST['alamat'] ?? '');
    $no_hp   = trim($_POST['no_hp'] ?? '');
    $keluhan = trim($_POST['keluhan'] ?? '');

    if ($nama === '' || $tgl === '' || $alamat === '' || $no_hp === '' || $keluhan === '') {
        $error = 'Semua kolom wajib diisi.';
    } else {
        $stmt = $conn->prepare('INSERT INTO pasien (nama, tanggal_lahir, alamat, no_hp, keluhan) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $nama, $tgl, $alamat, $no_hp, $keluhan);
        $stmt->execute();

        $_SESSION['pesan'] = 'Data berhasil disimpan';
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pasien</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: "Segoe UI", Arial, sans-serif; background: #f1f5f9; margin: 0; color: #1e293b; }
        .navbar { background: #0f766e; color: #fff; padding: 16px 30px; }
        .navbar h1 { margin: 0; font-size: 20px; }
        .navbar small { color: #b6e3dd; }
        .layout { display: grid; grid-template-columns: 360px 1fr; gap: 24px; padding: 24px 30px; align-items: start; }
        .layout.satu { grid-template-columns: 1fr; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; }
        .card h2 { margin: 0 0 15px; font-size: 17px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
        label { display: block; margin-top: 12px; font-size: 13px; font-weight: 600; color: #475569; }
        input, textarea { width: 100%; padding: 9px 10px; margin-top: 5px; border: 1px solid #cbd5e1; border-radius: 5px; font: inherit; }
        input:focus, textarea:focus { outline: 2px solid #0f766e; border-color: #0f766e; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #0f766e; color: #fff; border: 0; border-radius: 5px; font-size: 15px; cursor: pointer; }
        button:hover { background: #0b5f58; }
        .btn { display: inline-block; margin-bottom: 15px; padding: 10px 18px; background: #0f766e; color: #fff; border-radius: 5px; font-size: 15px; text-decoration: none; }
        .btn:hover { background: #0b5f58; }
        .kembali { display: block; margin-top: 14px; text-align: center; color: #0f766e; font-size: 14px; }
        .sukses { background: #dcfce7; color: #166534; border-left: 4px solid #16a34a; padding: 10px 14px; border-radius: 4px; margin-bottom: 15px; }
        .error { background: #fee2e2; color: #991b1b; border-left: 4px solid #dc2626; padding: 10px 14px; border-radius: 4px; margin-bottom: 15px; }
        .tabel { overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; font-size: 14px; }
        th { background: #f1f5f9; color: #475569; text-align: left; padding: 10px 12px; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
        td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        tbody tr:hover { background: #f8fafc; }
        .total { float: right; font-size: 13px; font-weight: normal; color: #64748b; }
        @media (max-width: 900px) { .layout { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Klinik Gweh Nih Bos</h1>
        <small>Dijamin sembuh, ga sembuh uang kembali dah</small>
    </div>

    <div class="layout">
        <div class="card">
            <h2>Tambah Pasien</h2>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <label>Nama</label>
                <input type="text" name="nama" required>
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" required>
                <label>Alamat</label>
                <input type="text" name="alamat" required>
                <label>No. HP</label>
                <input type="text" name="no_hp" required>
                <label>Keluhan</label>
                <textarea name="keluhan" rows="3" required></textarea>
                <button type="submit">Simpan</button>
            </form>

            <a class="kembali" href="index.php">Kembali ke daftar pasien</a>
        </div>
    </div>
</body>
</html>