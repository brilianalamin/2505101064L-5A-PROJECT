<?php 
include 'koneksi.php';
$id    = $_POST['id'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_hp  = $_POST['no_hp'];
$jenis_kelamin  = $_POST['jenis_kelamin'];

mysqli_query($koneksi,"UPDATE formulir_pendaftaran SET nama='$nama', alamat='$alamat', no_hp='$no_hp', jenis_kelamin='$jenis_kelamin' WHERE id='$id'");

header("location:index.php?pesan=update");
?>