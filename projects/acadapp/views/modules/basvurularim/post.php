<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {
    case 'unsubmitApplication':
        $update = $db->update('tUserApplications')
            ->where('uaId',decrypt($_POST['applicationId']))
            ->set([
                'uaConfirmStatus' => 'Hazırlık Sürecinde'
            ]);

        if($update){
            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Başvurunuz başarıyla geri çekilmiştir.',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Başvurunuz geri çekilemedi, lütfen daha sonra tekrar deneyiniz!',
            );
        }
        break;
}

echo json_encode($return);