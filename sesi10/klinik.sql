CREATE DATABASE klinik;
USE klinik;

CREATE TABLE pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    keluhan TEXT NOT NULL
);