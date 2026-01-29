<?php

// db connection
$server = "localhost";
$database = "koda_mailler";
$kullaniciadi = "koda_admin";
$sifre = "s2ms10ik!";

try {
    $db = new PDO("mysql:host=localhost;dbname=$database;charset=utf8", $kullaniciadi, $sifre);
} catch ( PDOException $e ){
    echo $e->getMessage();
}

$uniNames = array(
    'Bayburt Üniversitesi' => 'https://bayburt.edu.tr',
    'Ağrı İbrahim Çeçen Üniversitesi' => 'https://agri.edu.tr',
);