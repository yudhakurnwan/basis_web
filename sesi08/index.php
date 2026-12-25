<?php
    $nama = "John Cena";
    $hobby = "Programming";
    $umur = 25;
    $tahun_lahir = $tahun_sekarang - $umur;

    $tahun_sekarang = date("Y");
    $tahun_lahir = $tahun_sekarang - $umur;
    
    echo "Nama: " . $nama; echo "<br>";
    echo "Hobby: " . $hobby; echo "<br>";
    echo "Umur: " . $umur; echo "<br>";
    echo "Tahun Lahir: " .$tahun_lahir; echo "<br>";
?>
