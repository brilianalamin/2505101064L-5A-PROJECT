<!DOCTYPE html>
<html>
<head>
    <title>LATIHAN 7 PEMROGRAMAN WEB</title>
</head>
<body>

<form method="get">
<table border="0">
    <tr>
        <td>Nama</td>
        <td>:</td>
        <td><input type="text" name="nama"></td>
    </tr>

    <tr>
        <td>NIM</td>
        <td>:</td>
        <td><input type="text" name="nim"></td>
    </tr>

    <tr align="center">
        <td colspan="3">
            <input type="submit" name="submit" value="Simpan">
            <input type="reset" value="Reset">
        </td>
    </tr>
</table>
</form>

<?php
if (isset($_GET['submit'])) {
    $nama = $_GET['nama'];
    $nim  = $_GET['nim'];

    echo "<h3>INI OUTPUT SESUAI INPUTAN DARI FORM DI ATAS</h3>";
    echo "Nama : $nama <br>";
    echo "NIM : $nim";
}
?>

</body>
</html>
