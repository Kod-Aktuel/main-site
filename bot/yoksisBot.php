<?php
include 'config.php';
include 'function.php';
include 'yoksisServis.php';

error_reporting(0);

session_start();

$yoksisService = new yoksisService();

if(isset($_GET['url'])){
    echo 'Burada URL: '.$_GET['url'].'<br><br>';
    $page = $_GET['page']+1;
    $url = $_GET['url'];
    $uniId = $_GET['uniId'];
    $emailsFromYOKSIS = $yoksisService->getAllPersonsFromUniversity($url);
    $nextURL = $yoksisService->yoksisMainUrl.$emailsFromYOKSIS['nextUrl'];

    foreach ($emailsFromYOKSIS['data'] as $item):
        insertEmailToDB($item, $uniId);
    endforeach;

    if(!$emailsFromYOKSIS['nextUrl']){
        echo $uniId.' idli üniversite tamamlandı<br>';
        $update = $db->prepare('update allUniversitya set uniScanStatus = 3, uniScanDate = :uniScanDate where id = :id');
        $update->execute(array(
            'id' => $uniId,
            'uniScanDate' => date('d.m.Y H:i:s'),
        ));
    }else{
        echo '<script> window.location.href = "https://kodaktuel.com/bot/yoksisBot.php?url='.$nextURL.'&uniId='.$uniId.'&page='.$page.'"; </script>';
    }
}else{
    $allData = $yoksisService->getAllUniversity();

    $universitiesFromDB = $db->prepare('select * from allUniversitya where uniScanStatus = 2 limit 0,1');
    $universitiesFromDB->execute();

    if($universitiesFromDB->rowCount()){
        $universityFromDB = $universitiesFromDB->fetch();

        echo trim($universityFromDB['uniName']).' işlem başlandı<br>';

        foreach ($allData as $data):
            if(trim($universityFromDB['uniName']) == trim($data['universityName'])){
                $uniId = $universityFromDB['id'];
                $emailsFromYOKSIS = $yoksisService->getAllPersonsFromUniversity($data['universityUrl']);
                $nextURL = $yoksisService->yoksisMainUrl.$emailsFromYOKSIS['nextUrl'];

                foreach ($emailsFromYOKSIS['data'] as $item):
                    insertEmailToDB($item, $uniId);
                endforeach;

                break;
            }
        endforeach;

        echo '<script> window.location.href = "https://kodaktuel.com/bot/yoksisBot.php?url='.$nextURL.'&uniId='.$uniId.'&page=2"; </script>';
    }else{
        echo "Taranmaya hazır üniversite bulunamadı!";
    }
}
