<?php
$koneksi = mysqli_connect("localhost", "root", "", "perpuskotamadiun");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>