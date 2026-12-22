CREATE DATABASE IF NOT EXISTS koperasi;
USE koperasi;

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL
);

INSERT INTO barang (nama_barang, kategori, harga, stok) VALUES
('Buku Tulis', 'Alat Tulis', 5000, 100),
('Pulpen Hitam', 'Alat Tulis', 3000, 150),
('Pensil 2B', 'Alat Tulis', 2500, 120),
('Penghapus', 'Alat Tulis', 2000, 80),
('Map Plastik', 'Perlengkapan', 4000, 60),
('Kertas A4 1 Rim', 'Perlengkapan', 55000, 25),
('Air Mineral 600ml', 'Minuman', 4000, 200),
('Teh Kotak', 'Minuman', 5000, 90),
('Roti Cokelat', 'Makanan', 6000, 40),
('Mi Instan Cup', 'Makanan', 7000, 50);