CREATE DATABASE perpustakaan;
USE perpustakaan;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    isbn VARCHAR(20),
    stok INT NOT NULL DEFAULT 0
);

INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 6),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 4),
('Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 'Republika', 2004, 3),
('Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 4),
('Pulang', 'Tere Liye', 'Republika', 2015, 5),
('Bumi', 'Tere Liye', 'Gramedia Pustaka Utama', 2014, 6);