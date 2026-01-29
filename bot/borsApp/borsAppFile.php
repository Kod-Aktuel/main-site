<?php
// db connection
$server = "89.252.159.194";
$database = "kodaktue_borsApp";
$kullaniciadi = "kodaktue_admin";
$sifre = "cimbom255325";

try {
    $db = new PDO("mysql:host=$server;dbname=$database;charset=utf8", $kullaniciadi, $sifre);
} catch ( PDOException $e ){
    echo $e->getMessage();
}

$arr = file_get_contents('borsApp.json');
$arr = json_decode($arr);

$queryStr = 'SET SQL_SAFE_UPDATES = 0; ';
foreach ($arr as $key => $value):
    /*
    var_dump($key);
    var_dump($value->fiyat);
    var_dump($value->zaman);
    var_dump('******');
    */

    $query = $db->prepare('update tTumHisseler set hHisseAnlikFiyati = :anlik, hHisseAnlikFiyatGuncellenmeSaati = :zaman where hHisseKodu = :kod');
    $query->execute(array(
       'anlik' => str_replace(',','.',$value->fiyat),
       'zaman' => $value->zaman,
       'kod' => $key,
    ));
    if ($query->rowCount()){
        echo $key.' - başarılı<br>';
    }else{
        echo $key.' - olmadı<br>';
    }

endforeach;