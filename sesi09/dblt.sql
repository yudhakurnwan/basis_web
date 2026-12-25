create database portal_berita;
use portal_berita;
create table artikel(
    id int primary key auto_increment,
    judul varchar(100),
    isi text,
    tanggal date
);
insert into artikel(judul, isi, tanggal) values
('Berita 1', 'Isi berita 1', '2024-01-01'),
('Berita 2', 'Isi berita 2', '2024-02-01'),
('Berita 3', 'Isi berita 3', '2024-03-01');