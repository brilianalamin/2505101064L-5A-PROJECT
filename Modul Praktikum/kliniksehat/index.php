<!DOCTYPE html>
<html>
<head>
    <title>Formulir Klinik Sehat</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="judul">
    <h1>Formulir Pendaftaran</h1>
    <h2>Klinik Sehat</h2>
    <h3>www.kliniksehat.go.id</h3>
</div>

<br/>
    
    <?php 
    if(isset($_GET['pesan'])){
        $pesan = $_GET['pesan'];
        if($pesan == "input"){
            echo "Data berhasil di input.";
        }else if($pesan == "update"){
            echo "Data berhasil di update.";
        }else if($pesan == "hapus"){
            echo "Data berhasil di hapus.";
        }
    }
    ?>

    <br/>
    <a class="tombol" href="input.php">+ Tambah Data Baru</a>

<h3>Data Pendaftaran Pasien Klinik Sehat</h3>

<table class="table" border="1">
    <tr>
        <th>ID Pasien</th>
        <th>Nama Pasien</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Keluhan</th>
    </tr>

    <?php
        include "koneksi.php";
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM formulir_pendaftaran") or die(mysqli_error($koneksi));
        while ($data = mysqli_fetch_array($query_mysql)) {
    ?>

    <tr>
        <td><?= $data['id_pasien']; ?></td>
        <td><?= $data['nama_pasien']; ?></td>
        <td><?= $data['alamat']; ?></td>
        <td><?= $data['no_hp']; ?></td>
        <td><?= $data['keluhan']; ?></td>
        <td>
                <a class="edit" href="edit.php?id_pasien=<?php echo $data['id_pasien']; ?>">Edit</a>
                <a class="hapus" href="hapus.php?id_pasien=<?php echo $data['id_pasien']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>