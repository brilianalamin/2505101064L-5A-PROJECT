<?php 
include 'koneksi.php';
$id_pasien = $_POST['id_pasien'];
$nama_pasien = $_POST['nama_pasien'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$keluhan = $_POST['keluhan'];

mysqli_query($koneksi,"UPDATE formulir_pendaftaran SET nama_pasien='$nama_pasien', alamat='$alamat', no_hp='$no_hp', keluhan='$keluhan' WHERE id_pasien='$id_pasien'");

header("location:index.php?pesan=update");
?>