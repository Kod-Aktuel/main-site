<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'updateUserYOKId':
        $update = $db->update('tUsers')
                     ->where('uId',$_SESSION['uId'])
                     ->set([
                        'uYokId' => decrypt($_POST['userYokId'])
                     ]);

        if($update){
            $_SESSION['uYokId'] = decrypt($_POST['userYokId']);
            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'YÖKSİS ile eşleştirmeniz başarıyla yapıldı.'
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Veritabanı kaydı yapılamadı'
            );
        }
        break;
}

echo json_encode($return);