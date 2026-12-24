<!DOCTYPE html>
<html>
<head>
    <title>Update Data di Database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="judul">
    <h1>Update Data di Database dengan PHP</h1>
    <h2>Update data dari database</h2>
    <h3>www.servicesmotor.ac.id</h3>
</div>

<br/>
<a href="index.php">Lihat Semua Data</a>
<br/><br/>

<?php
    include "koneksi.php";
    $id_kendaraan = $_GET['id_kendaraan']; // ambil id_kendaraan dari URL
    $query_mysql = mysqli_query($koneksi,"SELECT * FROM formulir_pendaftaran WHERE id_kendaraan='$id_kendaraan'") or die(mysqli_error($koneksi));
    $data = mysqli_fetch_array($query_mysql);
?>

<form action="update.php" method="post">
    <table>
        <tr>
            <td>ID Kendaraan</td>
            <td>
                <input type="varchar" name="id_kendaraan" value="<?php echo $data['id_kendaraan']; ?>" readonly>
            </td>
        </tr>
        <tr>
            <td>Nama Pemilik</td>
            <td>
                <input type="varchar" name="nama_pemilik" value="<?php echo $data['nama_pemilik']; ?>">
            </td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>
                <input type="varchar" name="alamat" value="<?php echo $data['alamat']; ?>">
            </td>
        </tr>
        <tr>
            <td>No HP</td>
            <td>
                <input type="varchar" name="no_hp" value="<?php echo $data['no_hp']; ?>">
            </td>
        </tr>
        <tr>
            <td>Kendala</td>
            <td>
                <input type="varchar" name="kendala" value="<?php echo $data['kendala']; ?>">
            </td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"></td>
        </tr>
    </table>
</form>

</body>
</html>