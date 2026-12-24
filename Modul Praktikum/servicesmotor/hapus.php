<?php
include 'koneksi.php';
$id_kendaraan = $_GET['id_kendaraan'];
mysqli_query($koneksi,"DELETE FROM formulir_pendaftaran WHERE id_kendaraan='$id_kendaraan'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
?>