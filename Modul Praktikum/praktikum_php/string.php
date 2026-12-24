<!DOCTYPE html>
<html>
<head>
    <title>Praktikum String dan Tanggal</title>
</head>
<body>

<?php
$kalimat = "Universitas PGRI Madiun";

printf("Hasil strlen: %s<br>\n", strlen($kalimat));
printf("Hasil strtoupper: %s<br>\n", strtoupper($kalimat));
printf("Hasil strtolower: %s<br>\n", strtolower($kalimat));
printf("Hasil ucfirst: %s<br>\n", ucfirst($kalimat));
printf("Hasil ucwords: %s<br>\n", ucwords($kalimat));

print("Aslinya: $kalimat<br>\n");

printf("Tanggal Sekarang: %s<br>", date("d F Y"));
?>
</body>
</html>