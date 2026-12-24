<!DOCTYPE html>
<html>
<head>
    <title>Input Data Ke Database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Formulir Pendaftaran</h1>
        <h2>Klinik Sehat</h2>
        <h3>www.kliniksehat.go.id</h3>
    </div>

    <br/>

    <a href="index.php">Lihat Semua Data</a>

    <br/>
    <h3>Input data baru</h3>
    <form action="input-aksi.php" method="post">
        <table>
            <tr>
                <td>ID Pasien</td>
                <td><input type="varchar" name="id_pasien"></td>
            </tr>
            <tr>
                <td>Nama Pasien</td>
                <td><input type="varchar" name="nama_pasien"></td>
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
                <td>Keluhan</td>
                <td><input type="varchar" name="keluhan"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>