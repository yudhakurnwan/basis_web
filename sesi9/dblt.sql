create database portal-berita;
use portal-berita;
create table artikel(
    id int primary key auto_increment,
    judul varchar(100),
    isi text,
    tanggal date
);