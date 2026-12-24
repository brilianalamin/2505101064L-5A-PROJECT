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
    <h3>www.perpuskotamadiun.ac.id</h3>
</div>

<br/>
<a href="index.php">Lihat Semua Data</a>
<br/><br/>

<?php
    include "koneksi.php";
    $id = $_GET['id']; // ambil id dari URL
    $query_mysql = mysqli_query($koneksi,"SELECT * FROM formulir_pendaftaran WHERE id='$id'") or die(mysqli_error($koneksi));
    $data = mysqli_fetch_array($query_mysql);
?>

<form action="update.php" method="post">
    <table>
        <tr>
            <td>ID</td>
            <td>
                <input type="int" name="id" value="<?php echo $data['id']; ?>" readonly>
            </td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>
                <input type="varchar" name="nama" value="<?php echo $data['nama']; ?>">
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
            <td>Jenis Kelamin</td>
            <td>
                <input type="varchar" name="jenis_kelamin" value="<?php echo $data['jenis_kelamin']; ?>">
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