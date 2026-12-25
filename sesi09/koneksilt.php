<?php
    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "portal_berita",
    );
    if(!$conn){
        die ("koneksi terbelah jadi dua (gagal) : ".mysqli_connect_error());
    }