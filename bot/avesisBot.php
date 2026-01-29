<?php

// Dosya içeriklerini aldığımız link: https://avesis.inonu.edu.tr/arama?size=900&Bulunan%20Kay%C4%B1t%20T%C3%BCrleri[0]=Ara%C5%9Ft%C4%B1rmac%C4%B1lar

include 'config.php';
include 'function.php';

$uniler = $db->prepare('select * from allUniversitya where uniScanStatus = 0 limit 0,1');
$uniler->execute();
$uni = $uniler->fetch();

$uniId = $uni['id'];
$uniUrl = parse_url(trim($uni['uniUrl']));

isset($uniUrl['host']) ? $uniUrl = str_replace('www.','',$uniUrl['host']) : $uniUrl = str_replace('www.','',$uniUrl['path']);

//echo $uniUrl.'<br>';
$curl = curl_init();
curl_setopt_array($curl,[
    CURLOPT_URL => 'https://avesis.'.$uniUrl.'/proxy/search/_search?size=5000&type=Ara%C5%9Ft%C4%B1rmac%C4%B1lar',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER => false,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_CONNECTTIMEOUT => 10
]);
$data = curl_exec($curl);
curl_close($curl);

if($data){
    $result = json_decode($data);

    $arr = array();
    $i = 1;

    foreach ($result->hits->hits as $item):
        if(!in_array($item->_source->networkuserid, $arr)){
            array_push($arr, $item->_source->networkuserid);

            $link = 'https://avesis.'.$uniUrl.'/User/Details?networkUserId='.$item->_source->networkuserid;

            $sonuc = getEmailFromWebsite($link);

            if($sonuc[0]){
                if(insertEmailToDB($sonuc[0], $uniId))
                    echo $i.' --- '.$sonuc[0].' -- BAŞARILI ('.$item->_source->networkuserid.')<br>';
                else
                    echo $i.' --- '.$sonuc[0].' -- OLMADI ('.$item->_source->networkuserid.')<br>';
            }

            $i++;
        }
    endforeach;

    $update = $db->prepare('update allUniversitya set uniScanStatus = 1, uniScanDate = :uniScanDate where id = :id');
    $update->execute(array(
        'id' => $uniId,
        'uniScanDate' => date('d.m.Y H:i:s'),
    ));
}else{
    $update = $db->prepare('update allUniversitya set uniScanStatus = 2, uniScanDate = :uniScanDate where id = :id');
    $update->execute(array(
        'id' => $uniId,
        'uniScanDate' => date('d.m.Y H:i:s'),
    ));

    echo '<script> window.location.href = "https://kodaktuel.com/bot/avesisBot.php"; </script>';
}
