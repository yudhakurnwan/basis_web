<?php
    $jam_sekarang = 13;
    if ($jam_sekarang >= 6 && $jam_sekarang < 12) {
        echo "Pagi";
    } elseif ($jam_sekarang >=12 && $jam_sekarang < 15) {
        echo "Siang";
    } elseif ($jam_sekarang >= 15 && $jam_sekarang < 18) {
        echo "Sore";
    } else {
        echo "Malam";
    }
?>