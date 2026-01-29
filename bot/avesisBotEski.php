<?php

$uniler = $db->prepare('select * from universiteler where tarandi = 0 limit 0,1');
$uniler->execute();
$uni = $uniler->fetch();

$fileName = 'avesisDosyalar/'.$uni['uniFileNameInServer'];
$uniDomain = $uni['uniDomain'];
$uniId = $uni['id'];

$myfile = fopen($fileName, "r") or die("Unable to open file!");
$file = fread($myfile,filesize($fileName));
fclose($myfile);

preg_match_all('/<a\s+(?:[^>]*?\s+)?data-networkuserid="([^"]*)"/', $file, $result);

echo '---------------'.$uniDomain.'---------------<br><br><br>';
$j = 0;
foreach ($result[1] as $data):
    $link = 'https://avesis.'.$uniDomain.'/User/Details?networkUserId='.$data;

    $sonuc = getEmailFromWebsite($link);

    if($sonuc[0]){
        if(insertEmailToDB($sonuc[0], $uniId))
            echo $j.' --- '.$sonuc[0].' -- BAŞARILI ('.$data.')<br>';
        else
            echo $j.' --- '.$sonuc[0].' -- OLMADI ('.$data.')<br>';
    }

    $j++;
endforeach;

$update = $db->prepare('update universiteler set tarandi = 1, taranmaZamani = :taranmaZamani where id = :id');
$update->execute(array(
    'id' => $uniId,
    'taranmaZamani' => date('d.m.Y H:i:s'),
));