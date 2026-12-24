<?php 
include 'koneksi.php';

$id    = $_POST['id'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_hp  = $_POST['no_hp'];
$jenis_kelamin  = $_POST['jenis_kelamin'];

mysqli_query($koneksi, "INSERT INTO formulir_pendaftaran VALUES('$id','$nama','$alamat','$no_hp','$jenis_kelamin')");

header("location:index.php?pesan=input");
?>