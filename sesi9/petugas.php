<?php
require 'koneksi.php';

$username = 'petugas';
$password = password_hash('petugas123', PASSWORD_DEFAULT);
$nama     = 'Petugas Perpustakaan';

$stmt = $conn->prepare('INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $username, $password, $nama);
$stmt->execute();

echo 'User petugas berhasil dibuat. Username: petugas, Password: petugas123';