<?php
    &conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "portal-berita",
    );
    if(!&conn){
        die ("koneksi terbelah jadi dua (gagal) : ".mysqli_connect_error());
    } else {
        echo "sudah terjalin koneksi dengan baik"
    }