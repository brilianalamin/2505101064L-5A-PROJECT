<!DOCTYPE html>
<html>
<head>
    <title>LATIHAN 9 PEMROGRAMAN WEB</title>
</head>
<body>

<?php
// CARA PERTAMA MENDEKLARASIKAN ARRAY MULTIDIMENSI 
print("CARA PERTAMA MENDEKLARASIKAN ARRAY MULTIDIMENSI:<br>");

$buah = array(
    "apel" => array(
        "warna" => "merah",
        "rasa"  => "manis"
    ),
    "pisang" => array(
        "warna" => "kuning",
        "rasa"  => "manis"
    )
);

print("Warna buah apel adalah : ");
print($buah["apel"]["warna"] . "<br>");

print("Warna buah pisang adalah : ");
print($buah["pisang"]["warna"]);

echo "<br><br>";

// CARA KEDUA MENDEKLARASIKAN ARRAY MULTIDIMENSI (Index Array)
print("CARA KEDUA MENDEKLARASIKAN ARRAY MULTIDIMENSI:<br>");

$buah2 = array(
    array("apel", "merah", "manis"),
    array("pisang", "kuning", "manis")
);

echo $buah2[0][0] . " warna: " . $buah2[0][1] . " rasa: " . $buah2[0][2] . "<br>";
echo $buah2[1][0] . " warna: " . $buah2[1][1] . " rasa: " . $buah2[1][2];
?>

</body>
</html>