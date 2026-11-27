<?php

require_once 'Kucing.php';
require_once 'Anjing.php';

// Membuat objek kucing
$kucing = new Kucing();
$kucing->setNama("Milo");
$kucing->setUmur(2);

// Membuat objek anjing
$anjing = new Anjing();
$anjing->setNama("Bruno");
$anjing->setUmur(3);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Hewan</title>
</head>

<body>

    <h2>DATA HEWAN</h2>

    <h3>Data Kucing</h3>
    Nama: <?php echo $kucing->getNama(); ?><br>
    Umur: <?php echo $kucing->getUmur(); ?> tahun<br>
    Jenis: Kucing<br>
    Suara: <?php echo $kucing->getSuara(); ?><br>

    <hr>

    <h3>Data Anjing</h3>
    Nama: <?php echo $anjing->getNama(); ?><br>
    Umur: <?php echo $anjing->getUmur(); ?> tahun<br>
    Jenis: Anjing<br>
    Suara: <?php echo $anjing->getSuara(); ?><br>

</body>

</html>