<!DOCTYPE html>
<html>
<head>
    <title>Formulir Services Motor</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="judul">
    <h1>Formulir Pendaftaran</h1>
    <h2>Services Motor</h2>
    <h3>www.servicesmotor.go.id</h3>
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

<h3>Data Pendaftaran Antrian Services Motor</h3>

<table class="table" border="1">
    <tr>
        <th>ID Kendaraan</th>
        <th>Nama Pemilik</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Kendala</th>
    </tr>

    <?php
        include "koneksi.php";
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM formulir_pendaftaran") or die(mysqli_error($koneksi));
        while ($data = mysqli_fetch_array($query_mysql)) {
    ?>

    <tr>
        <td><?= $data['id_kendaraan']; ?></td>
        <td><?= $data['nama_pemilik']; ?></td>
        <td><?= $data['alamat']; ?></td>
        <td><?= $data['no_hp']; ?></td>
        <td><?= $data['kendala']; ?></td>
        <td>
                <a class="edit" href="edit.php?id_kendaraan=<?php echo $data['id_kendaraan']; ?>">Edit</a>
                <a class="hapus" href="hapus.php?id_kendaraan=<?php echo $data['id_kendaraan']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>