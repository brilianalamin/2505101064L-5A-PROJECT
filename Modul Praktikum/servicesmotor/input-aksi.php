<?php 
include 'koneksi.php';

$id_kendaraan = $_POST['id_kendaraan'];
$nama_pemilik = $_POST['nama_pemilik'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$kendala = $_POST['kendala'];

mysqli_query($koneksi, "INSERT INTO formulir_pendaftaran VALUES('$id_kendaraan','$nama_pemilik','$alamat','$no_hp','$kendala')");

header("location:index.php?pesan=input");
?>