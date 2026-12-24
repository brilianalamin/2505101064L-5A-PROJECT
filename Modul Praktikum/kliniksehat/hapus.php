<?php
include 'koneksi.php';
$id_pasien = $_GET['id_pasien'];
mysqli_query($koneksi,"DELETE FROM formulir_pendaftaran WHERE id_pasien='$id_pasien'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
?>