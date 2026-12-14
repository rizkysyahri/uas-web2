<?php
$koneksi = mysqli_connect('db', 'root', 'root', 'uas_rekam_medis');
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
