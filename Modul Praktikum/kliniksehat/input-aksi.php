<?php 
include 'koneksi.php';

$id_pasien = $_POST['id_pasien'];
$nama_pasien = $_POST['nama_pasien'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$keluhan = $_POST['keluhan'];

mysqli_query($koneksi, "INSERT INTO formulir_pendaftaran VALUES('$id_pasien','$nama_pasien','$alamat','$no_hp','$keluhan')");

header("location:index.php?pesan=input");
?>