<!DOCTYPE html>
<html>
<head>
    <title>Input Data Ke Database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Formulir Pendaftaran</h1>
        <h2>Perpustakaan Kota Madiun</h2>
        <h3>www.perpuskotamadiun.go.id</h3>
    </div>

    <br/>

    <a href="index.php">Lihat Semua Data</a>

    <br/>
    <h3>Input data baru</h3>
    <form action="input-aksi.php" method="post">
        <table>
            <tr>
                <td>ID</td>
                <td><input type="int" name="id"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="varchar" name="nama"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="varchar" name="alamat"></td>
            </tr>
            <tr>
                <td>No HP</td>
                <td><input type="varchar" name="no_hp"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td><input type="varchar" name="jenis_kelamin"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>