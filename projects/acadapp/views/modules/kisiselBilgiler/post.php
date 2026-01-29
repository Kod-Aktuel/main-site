<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {
    case 'updatePersonalInfos':
        $update = $db->update('tUsers')
                     ->where('uId',$_SESSION['uId'])
                        ->set([
                            'uTitle' => $_POST['uTitle'],
                            'uName' => $_POST['uName'],
                            'uSurname' => $_POST['uSurname'],
                            'uTCNo' => $_POST['uTCNo'],
                            'uPhone' => $_POST['uPhone'],
                            'uPhoto' => $_POST['uPhoto'],
                            'uMail' => $_POST['uMail'],
                            'uScopusId' => $_POST['uScopusId'],
                            'uResearchId' => $_POST['uResearchId'],
                            'uOrcidNo' => $_POST['uOrcidNo'],
                        ]);

        if($update){
            $return = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => 'Bilgileriniz başarıyla güncellendi.',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Bilgileriniz güncellenemedi, lütfen daha sonra tekrar deneyiniz.',
            );
        }
        break;
}

echo json_encode($return);