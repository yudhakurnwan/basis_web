create database kasir;
use kasir;

create table barang(
    id int primary key auto_increment,
    barang varchar(50) not null,
    harga int not null
);

insert into barang (barang, harga) values
('Beras', 10000),
('Minyak Goreng', 15000),
('Gula Pasir', 12000),
('Telur Ayam', 20000),
('Susu UHT', 8000);