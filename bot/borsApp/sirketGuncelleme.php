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

error_reporting(0);
$url ="https://www.kap.org.tr/tr/bist-sirketler";
$curl = curl_init();
curl_setopt_array($curl,[
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
]);

$data = curl_exec($curl);
$doc = new DOMDocument();
$doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$data);
$xpath = new DOMXpath($doc);
$veri  = $xpath->query('//*[@id="printAreaDiv"]/div[@class="column-type7 wmargin"]/div');

foreach ($veri as $a)
{
    $kod = $xpath->query('div[1]', $a)->item(0)->nodeValue;
    $ad = $xpath->query('div[2]', $a)->item(0)->nodeValue;
    $sehir = $xpath->query('div[3]', $a)->item(0)->nodeValue;

    $kod = trim($kod);
    if(strpos($kod,',')){
        $kodArr = explode(',',$kod);
        foreach ($kodArr as $k){
            if(strlen(trim($k)) > 3 && strlen(trim($k)) < 6){
                $kod = trim($k);
                break;
            }
        }
    }

    /*
    $sonuc[] = [
        'kod' => trim($kod),
        'ad' => trim($ad),
        'sehir' => trim($sehir),
    ];
    */
    /**/
    if($kod != 'Kod' && $kod != 'KAPTES'){
        $control = $db->prepare('select * from tTumHisseler where hHisseKodu = :kod');
        $control->execute(array(
            'kod' => trim($kod)
        ));
        if (!$control->rowCount()){
            echo 'girdi<br>';
            $query = $db->prepare('insert into tTumHisseler (hHisseKodu, hHisseAdi) values (:hHisseKodu, :hHisseAdi)');
            $query->execute(array(
                'hHisseKodu' => trim($kod),
                'hHisseAdi' => trim($ad),
            ));
            if ($query->rowCount())
                echo '   '.trim($kod).' - '. trim($ad) .'<span style="color:green">başarılı</span><br>';
            else
                echo '   '.trim($kod).' - '. trim($ad) .'<span style="color:red">başarısız</span><br>';
        }
    }

}
//echo '<pre>';
//print_r($sonuc);