<?php
$conn = mysqli_connect("localhost", "root", "", "koperasi");

if(!$conn){
        die ("koneksi terbelah jadi dua (gagal) : ".mysqli_connect_error());
    }