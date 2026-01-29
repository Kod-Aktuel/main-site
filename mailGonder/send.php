<?php
error_reporting(0);
include 'class.phpmailer.php';
require 'functions.php';

//http://kodaktuel.com/mailGonder/send.php?auth=tvVsmtco9kgUR1EsIY9S8v+raEUedUakt0618…
//auth = tvVsmtco9kgUR1EsIY9S8v+raEUedUakt06187rXZakt0618otE0Qpc=

/*
$send = eposta('m.y.taskesenligil@gmail.com','m.y.taskesenligil@gmail.com','Aktüel LABSİS | Laboratuvar Envanter Yönetim Sistemi');
if($send === true)
    echo 'oldu';
else
    echo $send;

die();
*/


if(isset($_GET['auth']) && decrypt($_GET['auth']) == 'aktuelAdmin.2022'){

    try {
        $db = new PDO("mysql:host=localhost;dbname=koda_mailler;charset=utf8", 'koda_admin', 's2ms10ik!');
    } catch ( PDOException $e ){
        echo $e->getMessage();
    }

    $query = $db->prepare('select * from allEmail where emailSendStatus = 0 and emailUnsubscribe = 0 and uniId != 38299 limit 0,50');
    $query->execute();

    foreach ($query as $row){
        $resp = eposta($row['email'],$row['email'],'Aktüel LABSİS | Laboratuvar Envanter Yönetim Sistemi');
        if($resp === true){
            echo 'oldu<br>';
            $queryUpdate = $db->prepare('update allEmail set emailSendStatus = 1, emailSendDate = :emailSendDate where email = :email');
            $queryUpdate->execute(array(
                'emailSendDate' => date('Y-m-d H:i:s'),
                'email' => $row['email'],
            ));
            echo '<br>******************<br>';
        }else{
            echo 'olmadı<br>';
            var_dump($resp);
            $queryUpdate = $db->prepare('update allEmail set emailSendStatus = 2, emailSendDate = :emailSendDate where email = :email');
            $queryUpdate->execute(array(
                'emailSendDate' => date('Y-m-d H:i:s'),
                'email' => $row['email'],
            ));
            echo '<br>******************<br>';
        }
    }
}else{
    echo "<script>window.location = 'https://kodaktuel.com';</script>";
}
