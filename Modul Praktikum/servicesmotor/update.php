<?php 
include 'koneksi.php';
$id_kendaraan = $_POST['id_kendaraan'];
$nama_pemilik = $_POST['nama_pemilik'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$kendala = $_POST['kendala'];

mysqli_query($koneksi,"UPDATE formulir_pendaftaran SET nama_pemilik='$nama_pemilik', alamat='$alamat', no_hp='$no_hp', kendala='$kendala' WHERE id_kendaraan='$id_kendaraan'");

header("location:index.php?pesan=update");
?>