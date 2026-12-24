<!DOCTYPE html>
<html>
<head>
    <title>Tugas String dan Tanggal</title>
</head>
<body>

<form method="post">
    Masukkan Nama, Email dan Password <br>
    Default Nama = belajar, Email = test@gmail.com dan Password = madiun
    <br><br>

    Isian data: <br>
    Nama : <input type="text" name="nama"><br>
    Email : <input type="text" name="email"><br>
    Password : <input type="password" name="password"><br><br>

    <input type="submit" value="Cek">
</form>

<?php
if (isset($_POST['email'])) {

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email)) {
        echo "Harap mengisi email <br>";
    } else {
        if ($email == "test@gmail.com") {
            echo "Alamat email $email valid<br>";
        } else {
            echo "Alamat email $email tidak valid<br>";
        }
    }

    // Validasi password
    $salt = "belajar";
    $pass_valid = crypt("madiun", $salt);
    $enkripsi   = crypt($password, $salt);

    if ($pass_valid === $enkripsi) {
        echo "Password valid<br>";
    } else {
        echo "Password salah<br>";
    }
}
?>

</body>
</html>