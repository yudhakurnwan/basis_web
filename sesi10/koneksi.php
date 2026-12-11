<?php
$conn = new mysqli('localhost', 'root', '', 'klinik');

if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}