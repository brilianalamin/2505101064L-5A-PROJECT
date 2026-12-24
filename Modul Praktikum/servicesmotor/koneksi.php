<?php
$koneksi = mysqli_connect("localhost", "root", "", "servicesmotor");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>